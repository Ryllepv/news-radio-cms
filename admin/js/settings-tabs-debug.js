/**
 * K5 News Radio - Settings Tab Debugger
 * This script helps diagnose and fix issues with the settings tabs
 */

console.log('Settings Tab Debugger initialized');

// Check tab structure on page load
document.addEventListener('DOMContentLoaded', function() {
    debugTabStructure();
    
    // Add debug click event to all tab buttons
    document.querySelectorAll('#settingsTabs .nav-link').forEach(button => {
        button.addEventListener('click', function(e) {
            console.log(`Tab clicked: ${this.id}`, {
                'data-bs-target': this.getAttribute('data-bs-target'),
                'aria-controls': this.getAttribute('aria-controls'),
                'isActive': this.classList.contains('active')
            });
            
            // Debug after a short delay to see if Bootstrap took action
            setTimeout(() => {
                const targetId = this.getAttribute('data-bs-target');
                const targetTab = document.querySelector(targetId);
                console.log(`After click check for ${targetId}:`, {
                    'tabExists': !!targetTab,
                    'isActive': targetTab ? targetTab.classList.contains('active') : false,
                    'isShown': targetTab ? targetTab.classList.contains('show') : false
                });
                
                // If target tab isn't showing, attempt to force it
                if (targetTab && !targetTab.classList.contains('show')) {
                    console.log('Tab not showing after click, attempting to force activate it');
                    forceActivateTab(this);
                }
            }, 50);
        });
    });
    
    // Add fix button to the page
    addFixButton();
});

// Add a button to manually fix tabs if they're not working
function addFixButton() {
    const container = document.querySelector('.settings-header');
    if (!container) return;
    
    const fixButton = document.createElement('button');
    fixButton.className = 'btn btn-sm btn-light ms-auto';
    fixButton.style.position = 'absolute';
    fixButton.style.right = '15px';
    fixButton.style.top = '15px';
    fixButton.innerHTML = '<i class="bi bi-wrench"></i> Fix Tabs';
    fixButton.addEventListener('click', function() {
        forceFixTabs();
    });
    
    // Ensure container has position relative for button positioning
    container.style.position = 'relative';
    container.appendChild(fixButton);
}

// Force fix all tabs
function forceFixTabs() {
    console.log('Attempting to force fix all tabs');
    
    // Make sure tab content divs exist and have correct IDs
    const tabButtons = document.querySelectorAll('#settingsTabs .nav-link');
    tabButtons.forEach(button => {
        const targetId = button.getAttribute('data-bs-target');
        if (!targetId) {
            console.error(`Button ${button.id} has no data-bs-target attribute`);
            return;
        }
        
        // Clean targetId
        const cleanId = targetId.startsWith('#') ? targetId.substring(1) : targetId;
        
        // Check if the target pane exists
        let targetPane = document.querySelector(targetId);
        if (!targetPane) {
            console.error(`Target pane ${targetId} not found for button ${button.id}`);
            
            // Look for a tab pane with the wrong ID that might correspond to this tab
            const possiblePane = document.querySelector(`.tab-pane[aria-labelledby="${button.id}"]`);
            if (possiblePane) {
                console.log(`Found possible matching pane with incorrect ID: ${possiblePane.id}`);
                possiblePane.id = cleanId;
                targetPane = possiblePane;
            }
        }
        
        // Add necessary classes to the tab pane
        if (targetPane) {
            if (!targetPane.classList.contains('tab-pane')) targetPane.classList.add('tab-pane');
            if (!targetPane.classList.contains('fade')) targetPane.classList.add('fade');
        }
    });
    
    // Force click the active tab or the first tab
    const activeTab = document.querySelector('#settingsTabs .nav-link.active') || 
                      document.querySelector('#settingsTabs .nav-link');
    
    if (activeTab) {
        console.log('Force activating tab:', activeTab.id);
        forceActivateTab(activeTab);
    }
    
    console.log('Tab fix attempted');
}

// Force activate a specific tab
function forceActivateTab(tabButton) {
    // Make all tabs inactive
    document.querySelectorAll('#settingsTabs .nav-link').forEach(btn => {
        btn.classList.remove('active');
        btn.setAttribute('aria-selected', 'false');
    });
    
    // Make all tab panes inactive
    document.querySelectorAll('.tab-pane').forEach(pane => {
        pane.classList.remove('show', 'active');
    });
    
    // Activate the specified tab
    tabButton.classList.add('active');
    tabButton.setAttribute('aria-selected', 'true');
    
    // Activate the corresponding tab pane
    const targetId = tabButton.getAttribute('data-bs-target');
    const targetPane = document.querySelector(targetId);
    
    if (targetPane) {
        targetPane.classList.add('show', 'active');
        console.log(`Activated tab ${tabButton.id} and pane ${targetId}`);
    } else {
        console.error(`Could not find target pane ${targetId}`);
    }
}

// Debug tab structure
function debugTabStructure() {
    console.group('Settings Tab Structure Debug');
    
    // Check tab container
    const tabContainer = document.getElementById('settingsTabs');
    if (!tabContainer) {
        console.error('Tab container #settingsTabs not found');
        console.groupEnd();
        return;
    }
    
    console.log('Tab container found:', tabContainer);
    
    // Check all tab buttons
    const tabButtons = tabContainer.querySelectorAll('.nav-link');
    console.log(`Found ${tabButtons.length} tab buttons`);
    
    // Check tab content container
    const tabContentContainer = document.getElementById('settingsTabsContent') || document.querySelector('.card-body .tab-content');
    if (!tabContentContainer) {
        console.error('Tab content container not found');
        console.groupEnd();
        return;
    }
    
    console.log('Tab content container found:', tabContentContainer);
    
    // Check all tab panes
    const tabPanes = tabContentContainer.querySelectorAll('.tab-pane');
    console.log(`Found ${tabPanes.length} tab panes`);
    
    // Verify matching between buttons and panes
    tabButtons.forEach(button => {
        const targetId = button.getAttribute('data-bs-target');
        const ariaControls = button.getAttribute('aria-controls');
        const targetPane = targetId ? document.querySelector(targetId) : null;
        
        console.log(`Tab button: ${button.id}`, {
            'text': button.textContent.trim(),
            'data-bs-target': targetId,
            'aria-controls': ariaControls,
            'targetPaneExists': !!targetPane,
            'isActive': button.classList.contains('active')
        });
        
        if (!targetPane) {
            console.error(`Target pane ${targetId} not found for button ${button.id}`);
        } else {
            console.log(`Tab pane: ${targetPane.id}`, {
                'isCorrectId': targetId.includes(targetPane.id),
                'aria-labelledby': targetPane.getAttribute('aria-labelledby'),
                'isActive': targetPane.classList.contains('active'),
                'isShown': targetPane.classList.contains('show')
            });
        }
    });
    
    console.groupEnd();
}

// Export debug functions to the window for console access
window.debugTabStructure = debugTabStructure;
window.forceFixTabs = forceFixTabs;
