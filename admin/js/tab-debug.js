/**
 * K5 News Radio Admin - Tab Debug Helper
 * This file helps diagnose tab issues in the admin panel
 */

console.log("Tab Debugger Loaded");

// Function to diagnose tab issues
function diagnoseTabIssues() {
    console.group("Tab System Diagnostics");
    
    // Check if Bootstrap is loaded
    if (typeof bootstrap !== 'undefined') {
        console.log("✓ Bootstrap is loaded", bootstrap.version);
    } else {
        console.error("✗ Bootstrap is NOT loaded");
    }
    
    // Check for tab elements
    const allTabs = document.querySelectorAll('.nav-tabs');
    console.log(`Found ${allTabs.length} tab elements in the page`);
    
    allTabs.forEach((tabs, i) => {
        console.group(`Tab set #${i+1} - ${tabs.id || 'unnamed'}`);
        
        const tabButtons = tabs.querySelectorAll('[data-bs-toggle="tab"]');
        console.log(`- ${tabButtons.length} tab buttons`);
        
        // Check for proper ARIA attributes
        const missingAttributes = Array.from(tabButtons).filter(btn => 
            !btn.hasAttribute('aria-controls') || 
            !btn.hasAttribute('role') ||
            !btn.hasAttribute('aria-selected')
        );
        
        if (missingAttributes.length) {
            console.warn(`- ⚠️ ${missingAttributes.length} buttons missing required ARIA attributes`);
        } else {
            console.log("- ✓ All tab buttons have proper ARIA attributes");
        }
        
        // Check active state
        const activeButtons = tabs.querySelectorAll('.nav-link.active');
        console.log(`- ${activeButtons.length} active buttons`);
        
        if (activeButtons.length === 0) {
            console.warn("- ⚠️ No active tab button found");
        } else if (activeButtons.length > 1) {
            console.warn("- ⚠️ Multiple active tab buttons found");
        }
        
        // Check tab content
        tabButtons.forEach(btn => {
            const targetId = btn.getAttribute('data-bs-target') || 
                             "#" + btn.getAttribute('aria-controls');
            
            const targetPane = document.querySelector(targetId);
            
            if (!targetPane) {
                console.error(`- ✗ Tab target not found: ${targetId} for button "${btn.textContent.trim()}"`);
            } else {
                const isActive = targetPane.classList.contains('active');
                const buttonActive = btn.classList.contains('active');
                
                if (buttonActive !== isActive) {
                    console.warn(`- ⚠️ Button/pane active state mismatch for "${btn.textContent.trim()}"`);
                }
            }
        });
        
        console.groupEnd();
    });
    
    // Specific check for settings tabs
    const settingsTabs = document.getElementById('settingsTabs');
    if (settingsTabs) {
        console.group("Settings Tabs Specific");
        
        // Check if tabs initialization has been run
        console.log("- Checking for event listeners on tab buttons");
        const firstTab = settingsTabs.querySelector('.nav-link');
        if (firstTab) {
            const events = getEventListeners(firstTab);
            console.log(`- Button has ${events.click ? events.click.length : 0} click listeners`);
        }
        
        console.groupEnd();
    }
    
    console.groupEnd();
    
    return "Tab diagnostics complete. See console for details.";
}

// Function to fix common tab issues
function quickFixTabs() {
    const settingsTabs = document.getElementById('settingsTabs');
    if (!settingsTabs) return "Settings tabs not found";
    
    // Re-initialize tabs
    const tabButtons = settingsTabs.querySelectorAll('.nav-link');
    tabButtons.forEach(btn => {
        // Ensure proper role
        btn.setAttribute('role', 'tab');
        
        // Make sure aria-selected is set
        if (!btn.hasAttribute('aria-selected')) {
            btn.setAttribute('aria-selected', btn.classList.contains('active') ? 'true' : 'false');
        }
        
        // Make sure data-bs-target is set
        if (!btn.hasAttribute('data-bs-target') && btn.hasAttribute('aria-controls')) {
            btn.setAttribute('data-bs-target', '#' + btn.getAttribute('aria-controls'));
        }
    });
    
    // Make sure at least one tab is active
    if (!settingsTabs.querySelector('.nav-link.active') && tabButtons.length > 0) {
        tabButtons[0].click();
    }
    
    return "Quick fix applied to settings tabs";
}

// Add to window for easy access in console
window.diagnoseTabIssues = diagnoseTabIssues;
window.quickFixTabs = quickFixTabs;

// Auto-run diagnostics when on settings page
setTimeout(() => {
    if (document.getElementById('settingsTabs')) {
        console.log("%c🔍 Tab Debugger: Running diagnostics automatically", "color: blue; font-weight: bold");
        diagnoseTabIssues();
    }
}, 1000);
