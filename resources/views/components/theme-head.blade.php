<!-- Google Fonts: Inter -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<!-- Tailwind CSS & CargoTrace Official Design System Tokens -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'sans-serif'],
                },
                colors: {
                    forest: {
                        dark: '#344B3A',
                        DEFAULT: '#405747',
                        900: '#283B2D',
                        800: '#344B3A',
                        700: '#405747',
                    },
                    sage: {
                        DEFAULT: '#789477',
                        soft: '#E8EFE5',
                        light: '#BAC8AF',
                    },
                    mocha: {
                        DEFAULT: '#A58B72',
                        hover: '#8E755D',
                        latte: '#D8C5AD',
                        beige: '#E9DCCB',
                    },
                    ivory: {
                        DEFAULT: '#F7F5EF',
                        border: '#E5E1D6',
                    },
                    ink: {
                        primary: '#283B2D',
                        secondary: '#858477',
                        muted: '#A5A497',
                    },
                    status: {
                        success: '#789477',
                        warning: '#C6A36E',
                        danger: '#C77C70',
                        info: '#6F91A7',
                    },
                },
                borderRadius: {
                    'card': '16px',
                    'hero': '18px',
                },
                boxShadow: {
                    'saas': '0 1px 2px rgba(40, 59, 45, 0.04), 0 4px 12px rgba(40, 59, 45, 0.03)',
                    'saas-md': '0 8px 24px -4px rgba(40, 59, 45, 0.08), 0 2px 6px -1px rgba(40, 59, 45, 0.04)',
                },
            },
        },
    };
</script>

<!-- Lucide Icons -->
<script src="https://unpkg.com/lucide@latest"></script>

<style>
    :root {
        --ct-dark-forest: #344B3A;
        --ct-forest: #405747;
        --ct-sage: #789477;
        --ct-soft-sage: #E8EFE5;
        --ct-light-sage: #BAC8AF;
        --ct-mocha: #A58B72;
        --ct-mocha-hover: #8E755D;
        --ct-latte: #D8C5AD;
        --ct-warm-beige: #E9DCCB;
        --ct-ivory: #F7F5EF;
        --ct-white: #FFFFFF;
        --ct-border: #E5E1D6;
        --ct-text-primary: #283B2D;
        --ct-text-secondary: #858477;
        --ct-text-muted: #A5A497;
        --ct-success: #789477;
        --ct-warning: #C6A36E;
        --ct-danger: #C77C70;
        --ct-info: #6F91A7;
        --ct-shadow-card: 0 1px 2px rgba(40, 59, 45, 0.04), 0 4px 12px rgba(40, 59, 45, 0.03);
        --ct-shadow-elevated: 0 8px 24px -4px rgba(40, 59, 45, 0.08), 0 2px 6px -1px rgba(40, 59, 45, 0.04);
    }

    html { scroll-behavior: smooth; font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
    body { background-color: var(--ct-ivory); color: var(--ct-text-primary); }
    .leaflet-container { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; z-index: 10; border-radius: 14px; background: #EFECE3; }
    .ct-map-soft .leaflet-tile-pane { filter: saturate(0.42) contrast(0.94) brightness(1.04) sepia(0.10); }
    .leaflet-popup-content-wrapper { border-radius: 14px !important; border: 1px solid #E5E1D6; box-shadow: var(--ct-shadow-elevated) !important; color: #283B2D; }
    .leaflet-popup-tip { background: #FFFFFF; }
    [x-cloak] { display: none !important; }
    aside::-webkit-scrollbar { width: 4px; }
    aside::-webkit-scrollbar-track { background: transparent; }
    aside::-webkit-scrollbar-thumb { background: rgba(186, 200, 175, 0.25); border-radius: 9999px; }

    /* Styled Laravel Pagination for Warm Ivory / Forest System */
    nav[role="navigation"] a,
    nav[role="navigation"] span[aria-current="page"] > span,
    nav[role="navigation"] span[aria-disabled="true"] > span {
        border-color: #E5E1D6 !important;
        border-radius: 10px;
    }
    nav[role="navigation"] span[aria-current="page"] > span {
        background-color: #344B3A !important;
        color: #FFFFFF !important;
        border-color: #344B3A !important;
    }
</style>
