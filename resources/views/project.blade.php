<x-app-layout title="project">

<!-- Custom Scoped Tailwind Setup -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            important: "#scoped-page", // <-- Scopes all Tailwind utility classes to this container only
            corePlugins: {
                preflight: false, // <-- Prevents Tailwind from resetting global HTML/body styles for the whole site
            },
            theme: {
                extend: {
                    "colors": {
                        "surface-bright": "#f8f9fa",
                        "on-secondary-container": "#316e52",
                        "primary": "#002715",
                        "inverse-surface": "#2e3132",
                        "surface-container-highest": "#e1e3e4",
                        "on-error-container": "#93000a",
                        "surface": "#f8f9fa",
                        "surface-tint": "#3e674f",
                        "inverse-on-surface": "#f0f1f2",
                        "surface-container-lowest": "#ffffff",
                        "primary-fixed-dim": "#a5d1b3",
                        "on-error": "#ffffff",
                        "on-surface-variant": "#414943",
                        "secondary": "#2c694e",
                        "on-tertiary": "#ffffff",
                        "on-primary-fixed": "#002111",
                        "surface-dim": "#d9dadb",
                        "on-tertiary-fixed-variant": "#3f4945",
                        "on-surface": "#191c1d",
                        "on-primary-container": "#7ea88d",
                        "primary-fixed": "#c0edcf",
                        "tertiary": "#1a221f",
                        "outline-variant": "#c1c8c1",
                        "surface-container": "#edeeef",
                        "tertiary-fixed-dim": "#bfc9c3",
                        "surface-variant": "#e1e3e4",
                        "secondary-fixed": "#b1f0ce",
                        "on-primary": "#ffffff",
                        "background": "#f8f9fa",
                        "secondary-fixed-dim": "#95d4b3",
                        "on-secondary": "#ffffff",
                        "primary-container": "#143d28",
                        "surface-container-low": "#f3f4f5",
                        "on-primary-fixed-variant": "#274f38",
                        "on-tertiary-container": "#97a19c",
                        "on-secondary-fixed": "#002114",
                        "tertiary-fixed": "#dbe5df",
                        "secondary-container": "#aeeecb",
                        "on-background": "#191c1d",
                        "error": "#ba1a1a",
                        "on-secondary-fixed-variant": "#0e5138",
                        "inverse-primary": "#a5d1b3",
                        "tertiary-container": "#2f3834",
                        "outline": "#717972",
                        "surface-container-high": "#e7e8e9",
                        "error-container": "#ffdad6",
                        "on-tertiary-fixed": "#151d1a"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "lg": "24px",
                        "xl": "48px",
                        "md": "16px",
                        "base": "8px",
                        "xxl": "80px",
                        "sm": "8px",
                        "margin-mobile": "16px",
                        "gutter": "24px",
                        "margin-desktop": "64px",
                        "xs": "4px"
                    },
                    "fontFamily": {
                        "headline-md": ["Manrope"],
                        "headline-xl": ["Manrope"],
                        "headline-lg": ["Manrope"],
                        "body-md": ["Manrope"],
                        "headline-xl-mobile": ["Manrope"],
                        "body-lg": ["Manrope"],
                        "label-sm": ["Manrope"]
                    },
                    "fontSize": {
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "headline-xl": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "headline-xl-mobile": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "label-sm": ["14px", {"lineHeight": "20px", "letterSpacing": "0.05em", "fontWeight": "600"}]
                    }
                },
            },
        }
    </script>
    <style>
        #scoped-page .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        #scoped-page {
            background-color: #f8f9fa;
        }
    </style>

<!-- Wrapper Div to enforce the Tailwind Scope -->
<div id="scoped-page">

    <!-- Hero Section -->
    <section class="relative w-full h-[716px] flex items-end overflow-hidden">
    <img alt="Modern Urban Oasis" class="absolute inset-0 w-full h-full object-cover" data-alt="A cinematic, high-angle wide shot of a professionally landscaped residential garden in Portland..." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDToN8-Tgm3r-kcFCzIoPsoCSTS-OH35vwOcaGgiYEKDh2aSURtQvbeakTrBAnSCzjsBLICmJTzy4Q7wA2B1M63vMgqsDMFgN3AIlablF7Abfxy3POPMAkhyfGWd3gwFSvtQVHeiBJT3-1qMRGPvbbN1b-iG2eRF-K9T1DYsodYNu0iD5NEUzsBip4zT9TOHBD75ABlhgKtZeIjIPr-YCzOpU2-FWmXKaBXaffjmb4nBGCUDg98p4MMoL8wrhpEU0YSwD-rxlOwEQBm"/>
    <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent"></div>
    <div class="relative w-full px-margin-desktop pb-xxl max-w-7xl mx-auto">
    <span class="inline-block bg-secondary-container text-on-secondary-fixed-variant px-md py-xs rounded-full font-label-sm text-label-sm mb-md">Featured Project</span>
    <h1 class="font-headline-xl text-headline-xl text-white mb-md max-w-3xl">Modern Urban Oasis - Residential Garden Transformation</h1>
    <p class="font-body-lg text-body-lg text-white/90 max-w-2xl">A harmonious blend of architectural precision and organic lushness, redefining urban living in the heart of Portland.</p>
    </div>
    </section>
    
    <!-- Project Content Grid -->
    <section class="px-margin-desktop py-xxl max-w-7xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-xxl">
    <!-- Project Overview (Main Column) -->
    <div class="lg:col-span-8">
    <h2 class="font-headline-lg text-headline-lg text-primary mb-lg">The Vision</h2>
    <div class="space-y-md text-on-surface-variant font-body-lg leading-relaxed">
    <p>Our client sought to transform their traditional, high-maintenance backyard into a sophisticated "outdoor room" that felt private, modern, and intrinsically connected to nature. The challenge was to balance the sharp angles of the home’s contemporary architecture with a landscape that felt soft and inviting.</p>
    <p>The resulting design utilizes structural elements—such as custom-cut Oregon basalt and charred cedar screens—to define distinct zones for dining, lounging, and meditation. Native Pacific Northwest plantings provide year-round texture while minimizing water consumption, achieving a sustainable yet luxurious aesthetic.</p>
    </div>
    <!-- Gallery Grid (Bento Style) -->
    <div class="mt-xxl grid grid-cols-1 md:grid-cols-2 gap-lg">
    <div class="md:col-span-2 group overflow-hidden rounded-xl bg-surface-container border border-outline-variant">
    <img alt="Custom Stonework Detail" class="w-full h-[400px] object-cover group-hover:scale-105 transition-transform duration-700" data-alt="..." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAn0Qy9WY6omT06VWUduL7oxYwVafDdaUL2TG3-RIANnD8egkItSyUlGIHSLWyKOnW3Pm7PPrSVTvacZLu4-lGXvjUFKokZVoTiVFLZFZNpMJ35RrAKqvauV7_1Q5sMeo8AyWljHzNCNvXYT7FVe1tELuMV0_P2rpP5qNFVMSmygSx2Kq4LqB2i7rVCbucYHMfdqk-jeLgM-AJx8BEpZBtOGlRg4u8GDCJm7M8rWFPFHEsBdHxgHj1mhPFSrw46jwU9inTBz6eCpddP"/>
    <div class="p-lg">
    <span class="text-label-sm font-label-sm text-secondary">Craftsmanship</span>
    <h3 class="text-headline-md font-headline-md text-primary">Custom Basalt Paving</h3>
    </div>
    </div>
    <div class="group overflow-hidden rounded-xl bg-surface-container border border-outline-variant">
    <img alt="Floral Borders" class="w-full h-[300px] object-cover group-hover:scale-105 transition-transform duration-700" data-alt="..." src="https://lh3.googleusercontent.com/aida-public/AB6AXuChjNfW53SQ1mckkMaW--oNfM7eFvb3-qS3rfBn-dMf8uRhJePrydFHwn_HKVPdpBsz3U57uQ7JosIJFkHfrk1CumkA3S6ktQlfjk8rJgqZ0Z2sM1_3Et8mK2KCPf8pAUvff3VGyBUyxfCUVMFUchdQ5emgr0uBWHkPCrwMC7xXOL_MYv8lmcs6C2YjYFU8AI0kKm8Ilot6YPdJ27Gw0LyFjKxjoNVB4x9gTKcZSz01-Zc4yZxyLybFV1_W25k1djSP5lWhe3t2v5uh"/>
    <div class="p-md">
    <span class="text-label-sm font-label-sm text-secondary">Softscape</span>
    <h3 class="text-headline-md font-headline-md text-primary">Seasonal Perennials</h3>
    </div>
    </div>
    <div class="group overflow-hidden rounded-xl bg-surface-container border border-outline-variant">
    <img alt="Lush Lawns" class="w-full h-[300px] object-cover group-hover:scale-105 transition-transform duration-700" data-alt="..." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBr7GsF6QWtijhuiCIx4BkmweEQW6cWb4CI1UJqnjO6JOauzUO3brtsMx_ENEUuzyeWQwP3wp-5JARHbxpBrM70Gy3xzeVhVp46MmXR05FO7bvZvv_ipV20ptGpqBs8wESCbe0AU83gOaDhbMm134a9WIF32BOhiAlND_4Iohrrj66CC2_UiUJmB4CgP7gGZHVVC7qpbjRsShulvDbUY1ZEtnymZ8NKt28gR_CW7W-3jtAuYfcIZXBwn4vah5VASPmU7Rvf-WogLEr1"/>
    <div class="p-md">
    <span class="text-label-sm font-label-sm text-secondary">Lawn Care</span>
    <h3 class="text-headline-md font-headline-md text-primary">Precision Turf</h3>
    </div>
    </div>
    </div>
    </div>
    <!-- Project Stats Sidebar -->
    <div class="lg:col-span-4 space-y-xl">
    <div class="bg-surface-container-low p-xl rounded-xl border border-outline-variant">
    <h4 class="font-headline-md text-headline-md text-primary mb-lg">Project Statistics</h4>
    <div class="space-y-lg">
    <div class="flex flex-col border-b border-outline-variant pb-md">
    <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Location</span>
    <span class="font-body-md text-body-md text-primary font-bold">Portland, OR</span>
    </div>
    <div class="flex flex-col border-b border-outline-variant pb-md">
    <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Service</span>
    <span class="font-body-md text-body-md text-primary font-bold">Full Garden Redesign</span>
    </div>
    <div class="flex flex-col border-b border-outline-variant pb-md">
    <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Completion Date</span>
    <span class="font-body-md text-body-md text-primary font-bold">July 2024</span>
    </div>
    <div class="flex flex-col border-b border-outline-variant pb-md">
    <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Total Area</span>
    <span class="font-body-md text-body-md text-primary font-bold">4,500 sq. ft.</span>
    </div>
    </div>
    <div class="mt-xl space-y-md">
    <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider block">Key Features</span>
    <div class="flex flex-wrap gap-sm">
    <span class="bg-tertiary-fixed text-on-tertiary-fixed font-label-sm px-md py-xs rounded-full">Irrigation System</span>
    <span class="bg-tertiary-fixed text-on-tertiary-fixed font-label-sm px-md py-xs rounded-full">Custom Lighting</span>
    <span class="bg-tertiary-fixed text-on-tertiary-fixed font-label-sm px-md py-xs rounded-full">Hardscaping</span>
    <span class="bg-tertiary-fixed text-on-tertiary-fixed font-label-sm px-md py-xs rounded-full">Native Plants</span>
    </div>
    </div>
    </div>
    <!-- Consultation Card -->
    <div class="bg-primary-container p-xl rounded-xl text-white">
    <h4 class="font-headline-md text-headline-md mb-md">Inspired by this project?</h4>
    <p class="font-body-md mb-lg opacity-80">Let us help you bring a similar level of precision and organic beauty to your own outdoor space.</p>
    <button class="w-full bg-surface text-primary py-md rounded-lg font-bold hover:bg-surface-dim transition-colors">
                                Schedule a Consultation
                            </button>
    </div>
    </div>
    </div>
    </section>
    
    <!-- CTA Section -->
    <section class="bg-surface-container-high py-xxl text-center px-margin-mobile">
    <div class="max-w-4xl mx-auto">
    <h2 class="font-headline-lg text-headline-lg text-primary mb-md">Ready to transform your space?</h2>
    <p class="font-body-lg text-body-lg text-on-surface-variant mb-xl">Our expert designers are ready to translate your vision into a living masterpiece.</p>
    <div class="flex flex-col sm:flex-row gap-lg justify-center">
    <button class="bg-primary-container text-white px-xxl py-md rounded-lg font-bold text-lg hover:bg-[#0D2A1C] transition-all">
                            Book a Consultation
                        </button>
    <button class="border-2 border-primary text-primary px-xxl py-md rounded-lg font-bold text-lg hover:bg-primary hover:text-white transition-all">
                            View More Projects
                        </button>
    </div>
    </div>
    </section>

</div>

</x-app-layout>