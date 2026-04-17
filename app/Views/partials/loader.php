<!--
    Page Loader Partial
    Full-screen spinner overlay shown while the page is loading.
    Hidden automatically via temple.js on window.load event.
    CSS fallback: auto-hides after 3s even if JS fails.
-->
<style>
    #page-loader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: #7B1E1E;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        transition: opacity 0.4s ease, visibility 0.4s ease;
        /* CSS fallback: fade out after 3s if JS never fires */
        animation: loader-auto-hide 0s 3s forwards;
    }

    @keyframes loader-auto-hide {
        to {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }
    }

    #page-loader.hidden {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        animation: none;
    }

    #page-loader .loader-spinner {
        width: 60px;
        height: 60px;
        border: 4px solid rgba(255, 255, 255, 0.2);
        border-top-color: #D4AF37;
        border-radius: 50%;
        animation: loader-spin 0.8s linear infinite;
    }

    @keyframes loader-spin {
        to { transform: rotate(360deg); }
    }
</style>
