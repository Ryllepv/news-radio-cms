/**
 * Debug script for settings tabs
 */
document.addEventListener('DOMContentLoaded', function() {
    console.log('Debug settings.js loaded');
    
    // Debug settings tabs
    const settingsTabs = document.getElementById('settingsTabs');
    if (settingsTabs) {
        console.log('Settings tabs found:', settingsTabs);
        
        // Log all tab buttons
        const tabButtons = settingsTabs.querySelectorAll('button[data-bs-toggle="tab"]');
        console.log('Tab buttons found:', tabButtons.length);
        tabButtons.forEach((btn, index) => {
            console.log(`Tab ${index + 1}:`, btn.id, btn.getAttribute('data-bs-target'));
            
            // Add click logger
            btn.addEventListener('click', function() {
                console.log(`Tab ${btn.id} clicked`);
                
                // Log target pane status
                const targetId = btn.getAttribute('data-bs-target');
                const targetPane = document.querySelector(targetId);
                if (targetPane) {
                    console.log(`Target pane ${targetId} found:`, targetPane.classList.contains('active'));
                } else {
                    console.log(`Target pane ${targetId} NOT found`);
                }
            });
        });
        
        // Log all tab panes
        const tabPanes = document.querySelectorAll('.tab-pane');
        console.log('Tab panes found:', tabPanes.length);
        tabPanes.forEach((pane, index) => {
            console.log(`Pane ${index + 1}:`, pane.id, pane.classList.contains('active'));
        });
    } else {
        console.log('Settings tabs NOT found');
    }
    
    // Add manual tab activator
    if (document.querySelector('#settingsTabs')) {
        window.activateSettingsTab = function(tabId) {
            const tab = document.getElementById(tabId);
            if (tab) {
                console.log(`Manually activating tab ${tabId}`);
                tab.click();
                return true;
            }
            return false;
        };
        console.log('Manual tab activator added. Use window.activateSettingsTab("tab-id") to activate a tab.');
    }
});
