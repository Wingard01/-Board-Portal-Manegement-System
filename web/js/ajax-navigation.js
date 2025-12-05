/**
 * AJAX Navigation for Yii2 Board System Portal
 * Handles sidebar navigation without page reloads
 */

class AjaxNavigation {
    constructor() {
        this.mainContentId = 'main-content';
        this.ajaxLinkClass = 'ajax-link';
        this.loadingClass = 'loading';
        this.init();
    }

    init() {
        this.bindEvents();
        this.handleInitialState();
    }

    bindEvents() {
        // Handle AJAX link clicks
        document.addEventListener('click', (e) => {
            const link = e.target.closest(`.${this.ajaxLinkClass}`);
            if (link) {
                e.preventDefault();
                this.handleNavigation(link);
            }
        });

        // Handle browser back/forward buttons
        window.addEventListener('popstate', (e) => {
            if (e.state && e.state.url) {
                this.loadUrl(e.state.url, null, false);
            }
        });

        // Prevent collapse toggles from interfering with AJAX links
        document.addEventListener('click', (e) => {
            const toggle = e.target.closest('[data-toggle="collapse"]');
            if (toggle && !toggle.classList.contains(this.ajaxLinkClass)) {
                // Let Bootstrap handle normal collapse toggles
                return;
            }
        });
    }

    handleInitialState() {
        // Store initial state for back navigation
        if (!history.state) {
            history.replaceState({
                url: window.location.href,
                title: document.title
            }, '', window.location.href);
        }
    }

    async handleNavigation(link) {
        const url = link.getAttribute('data-ajax-url') || link.getAttribute('href');
        const linkText = this.getLinkText(link);

        if (!url) {
            console.error('No URL found for AJAX navigation');
            return;
        }

        // Show loading state
        this.setLoadingState(link, true);

        try {
            await this.loadUrl(url, link);
            
            // Update browser history
            history.pushState({ url: url }, '', url);
            
        } catch (error) {
            console.error('AJAX navigation failed:', error);
            this.fallbackToNormalNavigation(url);
        } finally {
            // Remove loading state
            this.setLoadingState(link, false);
        }
    }

    async loadUrl(url, activeLink = null, updateActiveState = true) {
        // Show content loading state
        this.setContentLoadingState(true);

        try {
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html, */*'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const html = await response.text();

            // Update main content
            this.updateMainContent(html);

            // Update active state if specified
            if (updateActiveState && activeLink) {
                this.updateActiveState(activeLink);
            }

            // Update page title
            this.updatePageTitle();

            // Reinitialize scripts
            this.initializePageScripts();

        } catch (error) {
            throw error;
        } finally {
            this.setContentLoadingState(false);
        }
    }

    updateMainContent(html) {
        const mainContent = document.getElementById(this.mainContentId);
        
        if (!mainContent) {
            console.warn('Main content element not found, falling back to full page load');
            document.documentElement.innerHTML = html;
            return;
        }

        // Fade out current content
        mainContent.classList.add('fade-out');

        setTimeout(() => {
            // Replace content
            mainContent.innerHTML = html;
            
            // Fade in new content
            mainContent.classList.remove('fade-out');
            mainContent.classList.add('fade-in');

            // Remove fade-in class after animation
            setTimeout(() => {
                mainContent.classList.remove('fade-in');
            }, 300);
        }, 150);
    }

    updateActiveState(activeLink) {
        // Remove active class from all AJAX links
        document.querySelectorAll(`.${this.ajaxLinkClass}`).forEach(link => {
            link.classList.remove('active');
        });

        // Add active class to clicked link
        activeLink.classList.add('active');

        // Handle parent collapse state
        this.updateParentCollapseState(activeLink);
    }

    updateParentCollapseState(activeLink) {
        const parentCollapse = activeLink.closest('.collapse');
        if (parentCollapse && typeof $ !== 'undefined') {
            // Show the parent collapse using Bootstrap
            $(parentCollapse).collapse('show');

            // Update the parent toggle link state
            const parentToggle = document.querySelector(`[href="#${parentCollapse.id}"]`);
            if (parentToggle) {
                parentToggle.classList.remove('collapsed');
                parentToggle.setAttribute('aria-expanded', 'true');
            }
        }
    }

    updatePageTitle() {
        const mainContent = document.getElementById(this.mainContentId);
        const pageTitle = mainContent.querySelector('h1, .page-title') || 
                         document.querySelector('.menu-title.active');
        
        if (pageTitle) {
            const titleText = pageTitle.textContent.trim();
            document.title = `${titleText} - Board System Portal`;
        }
    }

    initializePageScripts() {
        // Reinitialize Bootstrap tooltips if available
        if (typeof $ !== 'undefined' && $.fn.tooltip) {
            $('[data-toggle="tooltip"]').tooltip();
        }

        // Reinitialize Bootstrap popovers if available
        if (typeof $ !== 'undefined' && $.fn.popover) {
            $('[data-toggle="popover"]').popover();
        }

        // Reinitialize any DataTables if available
        if (typeof $ !== 'undefined' && $.fn.DataTable) {
            $('.data-table').DataTable();
        }

        // Dispatch custom event for other scripts to hook into
        window.dispatchEvent(new CustomEvent('ajaxContentLoaded'));
    }

    setLoadingState(link, isLoading) {
        if (isLoading) {
            link.classList.add(this.loadingClass);
        } else {
            link.classList.remove(this.loadingClass);
        }
    }

    setContentLoadingState(isLoading) {
        const mainContent = document.getElementById(this.mainContentId);
        const wrapper = mainContent ? mainContent.closest('.main-content-wrapper') : null;

        if (wrapper) {
            if (isLoading) {
                wrapper.classList.add('updating');
            } else {
                wrapper.classList.remove('updating');
            }
        }
    }

    getLinkText(link) {
        const menuTitle = link.querySelector('.menu-title');
        return menuTitle ? menuTitle.textContent.trim() : link.textContent.trim();
    }

    fallbackToNormalNavigation(url) {
        console.warn('Falling back to normal navigation for:', url);
        window.location.href = url;
    }

    // Utility method to manually load a URL via AJAX
    loadUrlManually(url) {
        this.loadUrl(url);
    }

    // Utility method to refresh current page via AJAX
    refreshCurrentPage() {
        const currentUrl = window.location.href;
        this.loadUrl(currentUrl);
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.ajaxNavigation = new AjaxNavigation();
});

// Export for module systems
if (typeof module !== 'undefined' && module.exports) {
    module.exports = AjaxNavigation;
}