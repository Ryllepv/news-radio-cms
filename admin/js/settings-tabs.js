/**
 * Settings Tab Manager
 */
document.addEventListener('DOMContentLoaded', function() {
    // Wait a bit for all elements to be fully loaded and rendered
    setTimeout(() => {
        initializeSettingsTabs();
    }, 200);
});

function initializeSettingsTabs() {
    const settingsTabs = document.getElementById('settingsTabs');
    if (!settingsTabs) return;
    
    console.log('Initializing settings tabs...');
    
    // Get all tab buttons and panes
    const tabButtons = settingsTabs.querySelectorAll('button[data-bs-toggle="tab"]');
    const tabPanes = document.querySelectorAll('.tab-content .tab-pane');
    
    // Log for debugging
    console.log(`Found ${tabButtons.length} tab buttons and ${tabPanes.length} tab panes`);
    
    // Ensure Bootstrap Tab initialization
    tabButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all tabs
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabPanes.forEach(pane => {
                pane.classList.remove('show', 'active');
            });
            
            // Add active class to clicked tab
            this.classList.add('active');
            
            // Show the corresponding tab content
            const targetId = this.getAttribute('data-bs-target');
            if (targetId) {
                const targetPane = document.querySelector(targetId);
                if (targetPane) {
                    targetPane.classList.add('show', 'active');
                    console.log(`Activated tab: ${targetId}`);
                }
            }
        });
    });
    
    // Ensure first tab is active if none are
    if (!document.querySelector('#settingsTabs .nav-link.active')) {
        const firstTab = tabButtons[0];
        if (firstTab) firstTab.click();
    }
}
