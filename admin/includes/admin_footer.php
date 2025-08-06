                </div>
                <!-- Tab Content Ends -->
                
                <!-- Admin Footer -->
                <footer class="mt-5 pt-4 border-top text-center text-muted">
                    <div class="d-flex align-items-center justify-content-center mb-2">
                        <i class="bi bi-broadcast text-danger me-2"></i>
                        <span class="fw-bold">K5 News Radio</span>
                    </div>
                    <p class="small">Admin Dashboard &copy; <?php echo date('Y'); ?> - 88.7 FM • Olongapo's Voice</p>
                </footer>
            </div>
        </div>
    </div> <!-- End of container-fluid -->

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php if ($current_tab === 'settings'): ?>
    <!-- Settings tabs script -->
    <script src="js/settings-tabs.js"></script>
    <!-- Debug script for settings tabs -->
    <script src="js/debug-settings.js"></script>
    <?php endif; ?>
    
    <!-- Custom Admin JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Bootstrap tabs if they exist
            if (document.querySelector('.nav-tabs')) {
                const tabElements = document.querySelectorAll('[data-bs-toggle="tab"]');
                tabElements.forEach(el => {
                    el.addEventListener('click', function(event) {
                        event.preventDefault();
                        const tab = new bootstrap.Tab(el);
                        tab.show();
                    });
                });
                
                // Special handling for settings tabs
                if (document.getElementById('settingsTabs')) {
                    console.log('Settings tabs found, ensuring initialization');
                    
                    // Initialize all tabs within settings
                    const settingsTabButtons = document.querySelectorAll('#settingsTabs .nav-link');
                    settingsTabButtons.forEach(tabButton => {
                        tabButton.addEventListener('click', function(event) {
                            event.preventDefault();
                            
                            // Remove active class from all tabs
                            settingsTabButtons.forEach(btn => {
                                btn.classList.remove('active');
                                btn.setAttribute('aria-selected', 'false');
                            });
                            
                            // Add active class to clicked tab
                            this.classList.add('active');
                            this.setAttribute('aria-selected', 'true');
                            
                            // Show the corresponding tab content
                            const tabId = this.getAttribute('data-bs-target');
                            document.querySelectorAll('.tab-pane').forEach(pane => {
                                pane.classList.remove('show', 'active');
                            });
                            document.querySelector(tabId).classList.add('show', 'active');
                        });
                    });
                    
                    // Ensure the default tab is active
                    const defaultTab = document.querySelector('#settingsTabs .nav-link.active');
                    if (defaultTab) {
                        setTimeout(function() {
                            defaultTab.click();
                        }, 100);
                    }
                }
                });
            }
            
            // Enable tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
            
            // Enable popovers
            var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
            var popoverList = popoverTriggerList.map(function(popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl)
            });
            
            // Function to show toast notifications
            window.showToast = function(message, type = 'success') {
                const toastContainer = document.querySelector('.toast-container');
                const toast = document.createElement('div');
                
                // Map the type to our K5 color scheme
                let bgClass = 'bg-danger'; // Default to primary-red
                let icon = 'bi-exclamation-triangle';
                
                if (type === 'success') {
                    bgClass = 'bg-success';
                    icon = 'bi-check-circle';
                } else if (type === 'info') {
                    bgClass = 'bg-primary';
                    icon = 'bi-info-circle';
                } else if (type === 'warning') {
                    bgClass = 'bg-warning';
                    icon = 'bi-exclamation-circle';
                }
                
                toast.className = `toast align-items-center text-white ${bgClass} border-0`;
                toast.setAttribute('role', 'alert');
                toast.setAttribute('aria-live', 'assertive');
                toast.setAttribute('aria-atomic', 'true');
                
                const toastContent = `
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="bi ${icon}"></i> ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                `;
                
                toast.innerHTML = toastContent;
                toastContainer.appendChild(toast);
                
                const bsToast = new bootstrap.Toast(toast, {
                    autohide: true,
                    delay: 5000
                });
                
                bsToast.show();
                
                // Remove from DOM after hidden
                toast.addEventListener('hidden.bs.toast', function() {
                    toast.remove();
                });
            };
            
            // Handle form submissions with AJAX
            document.querySelectorAll('form[data-ajax="true"]').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const submitBtn = form.querySelector('button[type="submit"]');
                    const originalBtnText = submitBtn.innerHTML;
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...`;
                    
                    const formData = new FormData(form);
                    
                    fetch(form.action, {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showToast(data.message || 'Action completed successfully', 'success');
                            if (data.redirect) {
                                setTimeout(() => {
                                    window.location.href = data.redirect;
                                }, 1000);
                            } else if (data.reload) {
                                setTimeout(() => {
                                    window.location.reload();
                                }, 1000);
                            }
                        } else {
                            showToast(data.message || 'An error occurred', 'danger');
                        }
                    })
                    .catch(error => {
                        showToast('An unexpected error occurred', 'danger');
                        console.error('Error:', error);
                    })
                    .finally(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnText;
                    });
                });
            });
            
            // Confirm before delete actions
            document.querySelectorAll('[data-confirm]').forEach(element => {
                element.addEventListener('click', function(e) {
                    if (!confirm(this.dataset.confirm || 'Are you sure you want to delete this item?')) {
                        e.preventDefault();
                    }
                });
            });
        });
        
        // Add settings tab initialization when on settings tab
        if (document.getElementById('settingsTabs')) {
            console.log('Loading settings tab fixes');
            
            // Load the settings tab fix script
            const script = document.createElement('script');
            script.src = 'js/settings-tabs-fix.js';
            document.body.appendChild(script);
        }
    </script>
</body>
</html><?php // End of file ?>
