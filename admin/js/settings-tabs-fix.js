/**
 * K5 News Radio - Settings Tab Fix
 * 
 * This script fixes issues with nested tabs in the settings panel
 * of the admin interface.
 */

document.addEventListener('DOMContentLoaded', function() {
    // Wait a moment for all DOM elements to be fully loaded
    setTimeout(initializeSettingsTabs, 200);
});

/**
 * Initialize the settings tabs functionality
 */
function initializeSettingsTabs() {
    const settingsTabs = document.getElementById('settingsTabs');
    if (!settingsTabs) {
        console.log('Settings tabs not found in the DOM');
        return;
    }
    
    console.log('Initializing settings tabs...');
    
    // Get all tab buttons
    const tabButtons = settingsTabs.querySelectorAll('button.nav-link');
    
    // Add click event listeners
    tabButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all tabs
            tabButtons.forEach(btn => {
                btn.classList.remove('active');
                btn.setAttribute('aria-selected', 'false');
            });
            
            // Add active class to clicked tab
            this.classList.add('active');
            this.setAttribute('aria-selected', 'true');
            
            // Get the target pane ID
            const targetId = this.getAttribute('data-bs-target');
            
            // Hide all tab panes
            const tabPanes = document.querySelectorAll('.tab-pane');
            tabPanes.forEach(pane => {
                pane.classList.remove('show', 'active');
            });
            
            // Show the target tab pane
            const targetPane = document.querySelector(targetId);
            if (targetPane) {
                targetPane.classList.add('show', 'active');
            } else {
                console.error(`Tab pane ${targetId} not found`);
            }
        });
    });
    
    // Activate the first tab by default if no tab is active
    const activeTab = settingsTabs.querySelector('.nav-link.active');
    if (!activeTab && tabButtons.length > 0) {
        tabButtons[0].click();
    } else if (activeTab) {
        // Trigger the active tab to ensure content is displayed
        activeTab.click();
    }
    
    console.log('Settings tabs initialized');
}

/**
 * Debug function to log tab state
 */
function debugTabState() {
    const settingsTabs = document.getElementById('settingsTabs');
    if (!settingsTabs) return;
    
    const tabButtons = settingsTabs.querySelectorAll('button.nav-link');
    console.group('Settings Tabs State');
    
    tabButtons.forEach(button => {
        const isActive = button.classList.contains('active');
        const targetId = button.getAttribute('data-bs-target');
        const targetPane = document.querySelector(targetId);
        const isPaneActive = targetPane ? targetPane.classList.contains('active') : false;
        
        console.log(`Tab: ${button.textContent.trim()}`);
        console.log(`- Button active: ${isActive}`);
        console.log(`- Pane found: ${!!targetPane}`);
        console.log(`- Pane active: ${isPaneActive}`);
    });
    
    console.groupEnd();
}
