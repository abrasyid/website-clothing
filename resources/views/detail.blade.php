<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    @vite ('resources/css/app.css')
    <title>Website Clothing</title>
</head>
<body>
    {{-- Navbar --}}
    <header
        class="fixed top-0 z-50 flex w-full items-center justify-between border-b border-neutral-200 bg-white px-4 py-5 transition-all duration-700 md:grid md:grid-cols-3 md:px-24"
        id="navbar"
    >
        <div class="order-2 md:order-1" role="logo">
            <a href="/" class="font-primary text-primary text-2xl font-bold tracking-tight sm:text-3xl">ADKARA</a>
        </div>
        <nav class="hidden md:order-2 md:block md:justify-self-center">
            <ul class="flex md:space-x-8 lg:space-x-10">
                <li>
                    <a
                        href=""
                        class="font-primary text-primary font-normal hover:underline hover:underline-offset-1 md:text-[15px]"
                        >Men</a
                    >
                </li>
                <li>
                    <a
                        href=""
                        class="font-primary text-primary font-normal hover:underline hover:underline-offset-1 md:text-[15px]"
                        >Woman</a
                    >
                </li>
                <li>
                    <a
                        href=""
                        class="font-primary text-primary font-normal hover:underline hover:underline-offset-1 md:text-[15px]"
                        >Kids</a
                    >
                </li>
                <li>
                    <a
                        href=""
                        class="font-primary text-primary font-normal hover:underline hover:underline-offset-1 md:text-[15px]"
                        >Accessories</a
                    >
                </li>
            </ul>
        </nav>
        <div class="order-3 flex space-x-6 md:justify-self-end" role="icon">
            <a href="" aria-label="search">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" class="text-primary">
                    <path fill="currentColor" d="M15.5 14h-.79l-.28-.27A6.47 6.47 0 0 0 16 9.5A6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5S14 7.01 14 9.5S11.99 14 9.5 14" />
                </svg>
            </a>
            <a href="" aria-label="shopping-cart">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" class="text-primary">
                    <path fill="currentColor" d="M15.55 13c.75 0 1.41-.41 1.75-1.03l3.58-6.49A.996.996 0 0 0 20.01 4H5.21l-.94-2H1v2h2l3.6 7.59l-1.35 2.44C4.52 15.37 5.48 17 7 17h12v-2H7l1.1-2zM6.16 6h12.15l-2.76 5H8.53zM7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2s-.9-2-2-2m10 0c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2s2-.9 2-2s-.9-2-2-2" />
                </svg>
            </a>
            <a href="" aria-label="login-user">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" class="text-primary">
                    <path fill="currentColor" d="M12 6c1.1 0 2 .9 2 2s-.9 2-2 2s-2-.9-2-2s.9-2 2-2m0 10c2.7 0 5.8 1.29 6 2H6c.23-.72 3.31-2 6-2m0-12C9.79 4 8 5.79 8 8s1.79 4 4 4s4-1.79 4-4s-1.79-4-4-4m0 10c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4" />
                </svg>
            </a>
        </div>
        <div class="buttonToggle order-1 block md:hidden">
            <button
                class="rounded-lg bg-white px-3 py-2 text-slate-900 transition hover:bg-gray-100 hover:text-slate-800"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </header>
    {{-- Navbar End --}}

    {{-- Mobile Menu --}}
    <div class="mobileMenu fixed top-19 right-4 left-4 z-60 hidden rounded-lg bg-white">
        <ul class="space-y-1 rounded-lg shadow-sm">
            <li>
                <a
                    href="#"
                    class="font-primary text-primary block rounded-t-lg px-4 py-2 text-sm font-medium hover:bg-gray-100"
                    >Men</a
                >
            </li>
            <li>
                <a href="#" class="font-primary text-primary block px-4 py-2 text-sm font-medium hover:bg-gray-100"
                    >Woman</a
                >
            </li>
            <li>
                <a href="#" class="font-primary text-primary block px-4 py-2 text-sm font-medium hover:bg-gray-100"
                    >Kids</a
                >
            </li>
            <li>
                <a
                    href="#"
                    class="font-primary text-primary block rounded-b-lg px-4 py-2 text-sm font-medium hover:bg-gray-100"
                    >Accessories</a
                >
            </li>
        </ul>
    </div>
    {{-- Mobile Menu End --}}

    {{-- Main --}}
    <main class="mt-21">
        <div class="flex items-center space-x-2 border-b border-neutral-200 px-34 py-6">
            <a href="/" class="font-primary text-sm font-normal tracking-tight text-zinc-500">Home</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" class="text-zinc-500">
                <path fill="currentColor" d="M7.38 21.01c.49.49 1.28.49 1.77 0l8.31-8.31a.996.996 0 0 0 0-1.41L9.15 2.98c-.49-.49-1.28-.49-1.77 0s-.49 1.28 0 1.77L14.62 12l-7.25 7.25c-.48.48-.48 1.28.01 1.76" />
            </svg>
            <a href="" class="font-primary text-sm font-normal tracking-tight text-zinc-500">Outerwear</a>
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" class="text-zinc-500">
                <path fill="currentColor" d="M7.38 21.01c.49.49 1.28.49 1.77 0l8.31-8.31a.996.996 0 0 0 0-1.41L9.15 2.98c-.49-.49-1.28-.49-1.77 0s-.49 1.28 0 1.77L14.62 12l-7.25 7.25c-.48.48-.48 1.28.01 1.76" />
            </svg>
            <a href="" class="font-primary text-primary text-sm font-normal tracking-tight">Casual Denim Jacket</a>
        </div>
        <div class="mt-6 flex gap-12 px-34">
            <div class="w-160">
                <div class="bg-card h-140 rounded-2xl p-4">
                    <img src="/images/Casual Denim Jacket.webp" alt="" class="h-full w-full object-scale-down" />
                </div>
                <div class="mt-3 grid grid-cols-4 gap-x-4">
                    <div class="bg-card grid h-30 place-items-center rounded-2xl">
                        <img
                            src="/images/detail-product-1.webp"
                            alt=""
                            class="h-30 w-full rounded-2xl object-scale-down"
                        />
                    </div>
                    <div class="bg-card grid h-30 place-items-center rounded-2xl">
                        <img
                            src="/images/detail-product-3.webp"
                            alt=""
                            class="h-30 w-full rounded-2xl object-scale-down"
                        />
                    </div>
                    <div class="bg-card grid h-30 place-items-center rounded-2xl">
                        <img
                            src="/images/detail-product-4.webp"
                            alt=""
                            class="h-30 w-full rounded-2xl object-scale-down"
                        />
                    </div>
                    <div class="bg-card grid h-30 place-items-center rounded-2xl">
                        <img
                            src="/images/detail-product-2.webp"
                            alt=""
                            class="h-30 w-full rounded-2xl object-scale-down"
                        />
                    </div>
                </div>
            </div>
            <div class="flex flex-1 flex-col pt-4">
                <div class="w-fit rounded-lg bg-gray-100 px-3 py-1.5">
                    <p class="font-primary text-primary text-xs font-medium">New Arrival</p>
                </div>
                <div class="mt-4" id="info-product">
                    <h3 class="font-primary text-primary text-4xl font-semibold tracking-tight">Casual Denim Jacket</h3>
                    <div class="mt-3 flex items-center">
                        @for ($i = 0; $i < 5; $i++)
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" class="-ml-1.25">
                                <path fill="#FFC107" d="m12 16.102l-3.63 2.192q-.16.079-.297.064q-.136-.016-.265-.094q-.13-.08-.196-.226t-.012-.319l.966-4.11l-3.195-2.77q-.135-.11-.178-.263t.019-.293t.165-.23q.104-.087.28-.118l4.216-.368l1.644-3.892q.068-.165.196-.238T12 5.364t.288.073t.195.238l1.644 3.892l4.215.368q.177.03.281.119q.104.088.166.229q.061.14.018.293t-.178.263l-3.195 2.77l.966 4.11q.056.171-.011.318t-.197.226q-.128.08-.265.095q-.136.015-.296-.064z" />
                            </svg>
                        @endfor
                        <p class="font-primary ml-2 text-[13px] font-medium text-[#525252]">4.8 <span>(128 reviews)</span></p>
                    </div>
                    <div class="mt-4 flex items-center">
                        <h3 class="font-primary text-primary text-2xl font-semibold">Rp.159.000</h3>
                        <h4 class="font-primary ml-4 text-sm font-normal text-[#525252] line-through decoration-1">
                            Rp.199.000
                        </h4>
                        <span
                            class="font-primary ml-3 rounded-sm bg-[#FFE6E6] px-2 py-0.5 text-[10px] font-normal text-[#C82424]"
                            >-20%</span
                        >
                    </div>
                </div>
                <div class="mt-3">
                    <p class="font-primary text-primary text-[15px] leading-6 font-normal">Black canvas work jacket featuring a faux leather collar lined with silver studs and gothic logo embroidery on the chest. Designed with heavy-duty cotton canvas fabric, an antique brass zipper front.</p>
                </div>
                <div class="mt-5 border-t border-zinc-300 pt-4" id="additional-info">
                    <div class="space-y-4">
                        <h5 class="font-primary text-primary text-[13px] font-semibold">
                            Color: <span class="ml-1 font-medium text-zinc-700">Charcoal Gray</span>
                        </h5>
                        <div class="flex space-x-4">
                            <button
                                class="h-8 w-8 cursor-pointer rounded-full bg-orange-400 ring-2 ring-orange-400 ring-offset-2"
                            ></button>
                            <button class="h-8 w-8 cursor-pointer rounded-full bg-gray-400"></button>
                            <button class="h-8 w-8 cursor-pointer rounded-full bg-olive-400"></button>
                            <button class="h-8 w-8 cursor-pointer rounded-full bg-gray-900"></button>
                        </div>
                    </div>
                    <div class="mt-6 space-y-3.5">
                        <h5 class="font-primary text-primary text-[13px] font-semibold">
                            Size: <span class="text-primary ml-1 font-medium">M</span>
                        </h5>
                        <div class="flex space-x-3">
                            <button
                                class="font-primary text-primary h-9 w-13 cursor-pointer place-items-center rounded-lg border border-zinc-300 bg-white text-sm font-medium"
                            >
                                S
                            </button>
                            <button
                                class="font-primary border-primary h-9 w-13 cursor-pointer place-items-center rounded-lg border bg-black text-sm font-medium text-white"
                            >
                                M
                            </button>
                            <button
                                class="font-primary text-primary h-9 w-13 cursor-pointer place-items-center rounded-lg border border-zinc-300 bg-white text-sm font-medium"
                            >
                                L
                            </button>
                            <button
                                class="font-primary text-primary h-9 w-13 cursor-pointer place-items-center rounded-lg border border-zinc-300 bg-white text-sm font-medium"
                            >
                                XL
                            </button>
                            <button
                                class="font-primary text-primary h-9 w-13 cursor-pointer place-items-center rounded-lg border border-zinc-300 bg-white text-sm font-medium"
                            >
                                XXL
                            </button>
                        </div>
                    </div>
                    <div class="mt-5 space-y-3.5">
                        <h5 class="font-primary text-primary text-[13px] font-semibold">Quantity</h5>
                        <div class="flex h-12 w-fit items-center rounded-xl border border-zinc-300 bg-white">
                            <button
                                type="button"
                                data-quantity-action="decrease"
                                aria-label="Kurangi quantity"
                                class="font-primary text-primary px-4"
                            >
                                -
                            </button>
                            <input
                                type="number"
                                id="product-quantity"
                                name="quantity"
                                min="0"
                                step="1"
                                value="0"
                                class="font-primary [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none text-primary w-12 appearance-none text-center text-sm font-medium outline-none"
                            />
                            <button
                                type="button"
                                data-quantity-action="increase"
                                aria-label="Tambah quantity"
                                class="font-primary text-primary px-4"
                            >
                                +
                            </button>
                        </div>
                    </div>
                </div>
                <div class="mt-10 grid w-full grid-cols-2 items-center gap-4" id="add-product">
                    <button
                        type="button"
                        class="font-primary w-full cursor-pointer rounded-2xl border-2 border-black bg-black py-3.5 text-sm font-medium text-white transition-colors duration-200 hover:border-black/85 hover:bg-black/85"
                    >
                        BUY IT NOW
                    </button>
                    <button
                        type="button"
                        class="font-primary w-full cursor-pointer rounded-2xl border-2 border-black bg-white py-3.5 text-sm font-medium text-black transition-colors duration-200 hover:bg-black hover:text-white hover:opacity-90"
                    >
                        ADD TO CORT
                    </button>
                </div>
                <div class="mt-10 border-t border-zinc-300">
                    <details class="group border-b border-zinc-300 py-3">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
                            <h3 class="font-primary text-primary text-sm font-medium">Details Product</h3>
                            <span class="font-primary text-lg text-zinc-400 transition-transform group-open:rotate-45"
                                >+</span
                            >
                        </summary>
                        <p class="font-primary mt-4 pr-8 text-[13px] leading-6 text-zinc-500">Black canvas work jacket featuring a faux leather collar lined with silver studs and gothic logo embroidery on the chest. Designed with heavy-duty cotton canvas fabric, an antique brass zipper front, side welt pockets, a clean plain back, and a relaxed boxy fit.</p>
                    </details>
                    <details class="group border-b border-zinc-300 py-3">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
                            <h3 class="font-primary text-primary text-sm font-medium">Syarat dan Ketentuan</h3>
                            <span class="font-primary text-lg text-zinc-400 transition-transform group-open:rotate-45"
                                >+</span
                            >
                        </summary>
                        <p class="font-primary mt-4 pr-8 text-[13px] leading-6 text-zinc-500">Batas waktu pengajuan komplain maksimal 7 hari kalender sejak paket diterima.</p>
                    </details>
                </div>
            </div>
        </div>
        <div class="mt-24 px-34">
            <div class="flex justify-between">
                <h4 class="font-primary text-primary text-xl font-medium tracking-tight">You May Also Like</h4>
                <button
                    class="font-primary text-primary group inline-flex cursor-pointer items-center gap-1 text-sm font-normal"
                >
                    View All<span class="transition-transform duration-500 group-hover:translate-x-1"
                        ><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                            <path
                                fill="none"
                                stroke="currentColor"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M5 12h14m-6 6l6-6m-6-6l6 6"
                            /></svg
                    ></span>
                </button>
            </div>
            <div class="mt-6 grid grid-cols-4 gap-x-6 gap-y-8">
                <a href="/detail-product" class="block">
                    <div class="grid content-start gap-y-5">
                        <div class="bg-card relative flex h-68 w-full items-center justify-center rounded-2xl md:h-85">
                            <img
                                src="/images/Classic Cotton T-Shirt.webp"
                                alt="Product 1"
                                class="h-60 w-56 object-scale-down md:h-72"
                            />
                            <div class="absolute flex w-full justify-end self-start pt-3 pr-3">
                                <div class="border-primary grid h-6 w-6 place-items-center rounded-4xl border">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                        <path fill="#F43434" stroke="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="none" d="M7.75 3.5C5.127 3.5 3 5.76 3 8.547C3 14.125 12 20.5 12 20.5s9-6.375 9-11.953C21 5.094 18.873 3.5 16.25 3.5c-1.86 0-3.47 1.136-4.25 2.79c-.78-1.654-2.39-2.79-4.25-2.79" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class="grid gap-y-2">
                            <div class="grid gap-y-1">
                                <h5 class="font-primary text-primary text-base font-medium">Classic Cotton T'shirt</h5>
                                <div class="flex items-center gap-x-1">
                                    <div class="flex items-center gap-x-0.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                            <path fill="#FFC107" d="m12 16.102l-3.63 2.192q-.16.079-.297.064q-.136-.016-.265-.094q-.13-.08-.196-.226t-.012-.319l.966-4.11l-3.195-2.77q-.135-.11-.178-.263t.019-.293t.165-.23q.104-.087.28-.118l4.216-.368l1.644-3.892q.068-.165.196-.238T12 5.364t.288.073t.195.238l1.644 3.892l4.215.368q.177.03.281.119q.104.088.166.229q.061.14.018.293t-.178.263l-3.195 2.77l.966 4.11q.056.171-.011.318t-.197.226q-.128.08-.265.095q-.136.015-.296-.064z" />
                                        </svg>
                                        <span class="font-primary text-primary text-sm font-normal">4.9</span>
                                    </div>
                                    <span class="font-primary text-primary text-sm font-normal">(120)</span>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                <p class="font-primary text-primary text-base font-medium">Rp159.000</p>
                                <p class="font-primary text-sm font-normal text-[#9A9A9A] line-through decoration-1">Rp199.000</p>
                                <span
                                    class="font-primary rounded-4xl bg-[#FFE6E6] px-2 py-0.5 text-[10px] font-normal text-[#C82424]"
                                    >-20%</span
                                >
                            </div>
                        </div>
                    </div>
                </a>
                <a href="/detail-product" class="grid content-start gap-y-5">
                    <div class="bg-card relative flex h-68 w-full items-center justify-center rounded-2xl md:h-85">
                        <img
                            src="/images/Minimalis T-Shirt.webp"
                            alt="Product 1"
                            class="h-60 w-56 object-scale-down md:h-72"
                        />
                        <div class="absolute flex w-full justify-end self-start pt-3 pr-3">
                            <div class="border-primary grid h-6 w-6 place-items-center rounded-4xl border">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M7.75 3.5C5.127 3.5 3 5.76 3 8.547C3 14.125 12 20.5 12 20.5s9-6.375 9-11.953C21 5.094 18.873 3.5 16.25 3.5c-1.86 0-3.47 1.136-4.25 2.79c-.78-1.654-2.39-2.79-4.25-2.79" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="grid gap-y-2">
                        <div class="grid gap-y-1">
                            <h5 class="font-primary text-primary text-base font-medium">Minimalis T-Shirt</h5>
                            <div class="flex items-center gap-x-1">
                                <div class="flex items-center gap-x-0.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                        <path fill="#FFC107" d="m12 16.102l-3.63 2.192q-.16.079-.297.064q-.136-.016-.265-.094q-.13-.08-.196-.226t-.012-.319l.966-4.11l-3.195-2.77q-.135-.11-.178-.263t.019-.293t.165-.23q.104-.087.28-.118l4.216-.368l1.644-3.892q.068-.165.196-.238T12 5.364t.288.073t.195.238l1.644 3.892l4.215.368q.177.03.281.119q.104.088.166.229q.061.14.018.293t-.178.263l-3.195 2.77l.966 4.11q.056.171-.011.318t-.197.226q-.128.08-.265.095q-.136.015-.296-.064z" />
                                    </svg>
                                    <span class="font-primary text-primary text-sm font-normal">4.9</span>
                                </div>
                                <span class="font-primary text-primary text-sm font-normal">(120)</span>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <p class="font-primary text-primary text-base font-medium">Rp159.000</p>
                            <p class="font-primary text-sm font-normal text-[#9A9A9A] line-through decoration-1">Rp199.000</p>
                            <span
                                class="font-primary rounded-4xl bg-[#FFE6E6] px-2 py-0.5 text-[10px] font-normal text-[#C82424]"
                                >-20%</span
                            >
                        </div>
                    </div>
                </a>
                <a href="/detail-product" class="grid content-start gap-y-5">
                    <div class="bg-card relative flex h-68 w-full items-center justify-center rounded-2xl md:h-85">
                        <img
                            src="/images/Urban Street T-Shirt.webp"
                            alt="Product 1"
                            class="h-60 w-56 object-scale-down md:h-72"
                        />
                        <div class="absolute flex w-full justify-end self-start pt-3 pr-3">
                            <div class="border-primary grid h-6 w-6 place-items-center rounded-4xl border">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M7.75 3.5C5.127 3.5 3 5.76 3 8.547C3 14.125 12 20.5 12 20.5s9-6.375 9-11.953C21 5.094 18.873 3.5 16.25 3.5c-1.86 0-3.47 1.136-4.25 2.79c-.78-1.654-2.39-2.79-4.25-2.79" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="grid gap-y-2">
                        <div class="grid gap-y-1">
                            <h5 class="font-primary text-primary text-base font-medium">Urban Street T-Shirt</h5>
                            <div class="flex items-center gap-x-1">
                                <div class="flex items-center gap-x-0.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                        <path fill="#FFC107" d="m12 16.102l-3.63 2.192q-.16.079-.297.064q-.136-.016-.265-.094q-.13-.08-.196-.226t-.012-.319l.966-4.11l-3.195-2.77q-.135-.11-.178-.263t.019-.293t.165-.23q.104-.087.28-.118l4.216-.368l1.644-3.892q.068-.165.196-.238T12 5.364t.288.073t.195.238l1.644 3.892l4.215.368q.177.03.281.119q.104.088.166.229q.061.14.018.293t-.178.263l-3.195 2.77l.966 4.11q.056.171-.011.318t-.197.226q-.128.08-.265.095q-.136.015-.296-.064z" />
                                    </svg>
                                    <span class="font-primary text-primary text-sm font-normal">4.9</span>
                                </div>
                                <span class="font-primary text-primary text-sm font-normal">(120)</span>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <p class="font-primary text-primary text-base font-medium">Rp159.000</p>
                            <p class="font-primary text-sm font-normal text-[#9A9A9A] line-through decoration-1">Rp199.000</p>
                            <span
                                class="font-primary rounded-4xl bg-[#FFE6E6] px-2 py-0.5 text-[10px] font-normal text-[#C82424]"
                                >-20%</span
                            >
                        </div>
                    </div>
                </a>
                <a href="/detail-product" class="grid content-start gap-y-5">
                    <div class="bg-card relative flex h-68 w-full items-center justify-center rounded-2xl md:h-85">
                        <img
                            src="/images/Modern Bomber Jacket.webp"
                            alt="Product 1"
                            class="h-60 w-56 object-scale-down md:h-72"
                        />
                        <div class="absolute flex w-full justify-end self-start pt-3 pr-3">
                            <div class="border-primary grid h-6 w-6 place-items-center rounded-4xl border">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M7.75 3.5C5.127 3.5 3 5.76 3 8.547C3 14.125 12 20.5 12 20.5s9-6.375 9-11.953C21 5.094 18.873 3.5 16.25 3.5c-1.86 0-3.47 1.136-4.25 2.79c-.78-1.654-2.39-2.79-4.25-2.79" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="grid gap-y-2">
                        <div class="grid gap-y-1">
                            <h5 class="font-primary text-primary text-base font-medium">Modern Bomber Jacket</h5>
                            <div class="flex items-center gap-x-1">
                                <div class="flex items-center gap-x-0.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                        <path fill="#FFC107" d="m12 16.102l-3.63 2.192q-.16.079-.297.064q-.136-.016-.265-.094q-.13-.08-.196-.226t-.012-.319l.966-4.11l-3.195-2.77q-.135-.11-.178-.263t.019-.293t.165-.23q.104-.087.28-.118l4.216-.368l1.644-3.892q.068-.165.196-.238T12 5.364t.288.073t.195.238l1.644 3.892l4.215.368q.177.03.281.119q.104.088.166.229q.061.14.018.293t-.178.263l-3.195 2.77l.966 4.11q.056.171-.011.318t-.197.226q-.128.08-.265.095q-.136.015-.296-.064z" />
                                    </svg>
                                    <span class="font-primary text-primary text-sm font-normal">4.9</span>
                                </div>
                                <span class="font-primary text-primary text-sm font-normal">(120)</span>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <p class="font-primary text-primary text-base font-medium">Rp159.000</p>
                            <p class="font-primary text-sm font-normal text-[#9A9A9A] line-through decoration-1">Rp199.000</p>
                            <span
                                class="font-primary rounded-4xl bg-[#FFE6E6] px-2 py-0.5 text-[10px] font-normal text-[#C82424]"
                                >-20%</span
                            >
                        </div>
                    </div>
                </a>
                <a href="/detail-product" class="grid content-start gap-y-5">
                    <div class="bg-card relative flex h-68 w-full items-center justify-center rounded-2xl md:h-85">
                        <img
                            src="/images/Casual Denim Jacket.webp"
                            alt="Product 1"
                            class="h-60 w-56 object-scale-down md:h-72"
                        />
                        <div class="absolute flex w-full justify-end self-start pt-3 pr-3">
                            <div class="border-primary grid h-6 w-6 place-items-center rounded-4xl border">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M7.75 3.5C5.127 3.5 3 5.76 3 8.547C3 14.125 12 20.5 12 20.5s9-6.375 9-11.953C21 5.094 18.873 3.5 16.25 3.5c-1.86 0-3.47 1.136-4.25 2.79c-.78-1.654-2.39-2.79-4.25-2.79" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="grid gap-y-2">
                        <div class="grid gap-y-1">
                            <h5 class="font-primary text-primary text-base font-medium">Casual Denim Jacket</h5>
                            <div class="flex items-center gap-x-1">
                                <div class="flex items-center gap-x-0.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                        <path fill="#FFC107" d="m12 16.102l-3.63 2.192q-.16.079-.297.064q-.136-.016-.265-.094q-.13-.08-.196-.226t-.012-.319l.966-4.11l-3.195-2.77q-.135-.11-.178-.263t.019-.293t.165-.23q.104-.087.28-.118l4.216-.368l1.644-3.892q.068-.165.196-.238T12 5.364t.288.073t.195.238l1.644 3.892l4.215.368q.177.03.281.119q.104.088.166.229q.061.14.018.293t-.178.263l-3.195 2.77l.966 4.11q.056.171-.011.318t-.197.226q-.128.08-.265.095q-.136.015-.296-.064z" />
                                    </svg>
                                    <span class="font-primary text-primary text-sm font-normal">4.9</span>
                                </div>
                                <span class="font-primary text-primary text-sm font-normal">(120)</span>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <p class="font-primary text-primary text-base font-medium">Rp159.000</p>
                            <p class="font-primary text-sm font-normal text-[#9A9A9A] line-through decoration-1">Rp199.000</p>
                            <span
                                class="font-primary rounded-4xl bg-[#FFE6E6] px-2 py-0.5 text-[10px] font-normal text-[#C82424]"
                                >-20%</span
                            >
                        </div>
                    </div>
                </a>
                <a href="/detail-product" class="grid content-start gap-y-5">
                    <div class="bg-card relative flex h-68 w-full items-center justify-center rounded-2xl md:h-85">
                        <img
                            src="/images/Slim Fit Blue Jeans.webp"
                            alt="Product 1"
                            class="h-60 w-56 object-scale-down md:h-72"
                        />
                        <div class="absolute flex w-full justify-end self-start pt-3 pr-3">
                            <div class="border-primary grid h-6 w-6 place-items-center rounded-4xl border">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M7.75 3.5C5.127 3.5 3 5.76 3 8.547C3 14.125 12 20.5 12 20.5s9-6.375 9-11.953C21 5.094 18.873 3.5 16.25 3.5c-1.86 0-3.47 1.136-4.25 2.79c-.78-1.654-2.39-2.79-4.25-2.79" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="grid gap-y-2">
                        <div class="grid gap-y-1">
                            <h5 class="font-primary text-primary text-base font-medium">Slim Fit Blue Jeans</h5>
                            <div class="flex items-center gap-x-1">
                                <div class="flex items-center gap-x-0.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                        <path fill="#FFC107" d="m12 16.102l-3.63 2.192q-.16.079-.297.064q-.136-.016-.265-.094q-.13-.08-.196-.226t-.012-.319l.966-4.11l-3.195-2.77q-.135-.11-.178-.263t.019-.293t.165-.23q.104-.087.28-.118l4.216-.368l1.644-3.892q.068-.165.196-.238T12 5.364t.288.073t.195.238l1.644 3.892l4.215.368q.177.03.281.119q.104.088.166.229q.061.14.018.293t-.178.263l-3.195 2.77l.966 4.11q.056.171-.011.318t-.197.226q-.128.08-.265.095q-.136.015-.296-.064z" />
                                    </svg>
                                    <span class="font-primary text-primary text-sm font-normal">4.9</span>
                                </div>
                                <span class="font-primary text-primary text-sm font-normal">(120)</span>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <p class="font-primary text-primary text-base font-medium">Rp159.000</p>
                            <p class="font-primary text-sm font-normal text-[#9A9A9A] line-through decoration-1">Rp199.000</p>
                            <span
                                class="font-primary rounded-4xl bg-[#FFE6E6] px-2 py-0.5 text-[10px] font-normal text-[#C82424]"
                                >-20%</span
                            >
                        </div>
                    </div>
                </a>
                <a href="/detail-product" class="grid content-start gap-y-5">
                    <div class="bg-card relative flex h-68 w-full items-center justify-center rounded-2xl md:h-85">
                        <img
                            src="/images/Vintage Denim Jeans.webp"
                            alt="Product 1"
                            class="h-60 w-56 object-scale-down md:h-72"
                        />
                        <div class="absolute flex w-full justify-end self-start pt-3 pr-3">
                            <div class="border-primary grid h-6 w-6 place-items-center rounded-4xl border">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M7.75 3.5C5.127 3.5 3 5.76 3 8.547C3 14.125 12 20.5 12 20.5s9-6.375 9-11.953C21 5.094 18.873 3.5 16.25 3.5c-1.86 0-3.47 1.136-4.25 2.79c-.78-1.654-2.39-2.79-4.25-2.79" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="grid gap-y-2">
                        <div class="grid gap-y-1">
                            <h5 class="font-primary text-primary text-base font-medium">Vintage Denim Jeans</h5>
                            <div class="flex items-center gap-x-1">
                                <div class="flex items-center gap-x-0.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                        <path fill="#FFC107" d="m12 16.102l-3.63 2.192q-.16.079-.297.064q-.136-.016-.265-.094q-.13-.08-.196-.226t-.012-.319l.966-4.11l-3.195-2.77q-.135-.11-.178-.263t.019-.293t.165-.23q.104-.087.28-.118l4.216-.368l1.644-3.892q.068-.165.196-.238T12 5.364t.288.073t.195.238l1.644 3.892l4.215.368q.177.03.281.119q.104.088.166.229q.061.14.018.293t-.178.263l-3.195 2.77l.966 4.11q.056.171-.011.318t-.197.226q-.128.08-.265.095q-.136.015-.296-.064z" />
                                    </svg>
                                    <span class="font-primary text-primary text-sm font-normal">4.9</span>
                                </div>
                                <span class="font-primary text-primary text-sm font-normal">(120)</span>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <p class="font-primary text-primary text-base font-medium">Rp159.000</p>
                            <p class="font-primary text-sm font-normal text-[#9A9A9A] line-through decoration-1">Rp199.000</p>
                            <span
                                class="font-primary rounded-4xl bg-[#FFE6E6] px-2 py-0.5 text-[10px] font-normal text-[#C82424]"
                                >-20%</span
                            >
                        </div>
                    </div>
                </a>
                <a href="/detail-product" class="grid content-start gap-y-5">
                    <div class="bg-card relative flex h-68 w-full items-center justify-center rounded-2xl md:h-85">
                        <img
                            src="/images/Classic Baseball Cap.webp"
                            alt="Product 1"
                            class="h-60 w-56 object-scale-down md:h-72"
                        />
                        <div class="absolute flex w-full justify-end self-start pt-3 pr-3">
                            <div class="border-primary grid h-6 w-6 place-items-center rounded-4xl border">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M7.75 3.5C5.127 3.5 3 5.76 3 8.547C3 14.125 12 20.5 12 20.5s9-6.375 9-11.953C21 5.094 18.873 3.5 16.25 3.5c-1.86 0-3.47 1.136-4.25 2.79c-.78-1.654-2.39-2.79-4.25-2.79" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="grid gap-y-2">
                        <div class="grid gap-y-1">
                            <h5 class="font-primary text-primary text-base font-medium">Classic Baseball Cap</h5>
                            <div class="flex items-center gap-x-1">
                                <div class="flex items-center gap-x-0.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                        <path fill="#FFC107" d="m12 16.102l-3.63 2.192q-.16.079-.297.064q-.136-.016-.265-.094q-.13-.08-.196-.226t-.012-.319l.966-4.11l-3.195-2.77q-.135-.11-.178-.263t.019-.293t.165-.23q.104-.087.28-.118l4.216-.368l1.644-3.892q.068-.165.196-.238T12 5.364t.288.073t.195.238l1.644 3.892l4.215.368q.177.03.281.119q.104.088.166.229q.061.14.018.293t-.178.263l-3.195 2.77l.966 4.11q.056.171-.011.318t-.197.226q-.128.08-.265.095q-.136.015-.296-.064z" />
                                    </svg>
                                    <span class="font-primary text-primary text-sm font-normal">4.9</span>
                                </div>
                                <span class="font-primary text-primary text-sm font-normal">(120)</span>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <p class="font-primary text-primary text-base font-medium">Rp159.000</p>
                            <p class="font-primary text-sm font-normal text-[#9A9A9A] line-through decoration-1">Rp199.000</p>
                            <span
                                class="font-primary rounded-4xl bg-[#FFE6E6] px-2 py-0.5 text-[10px] font-normal text-[#C82424]"
                                >-20%</span
                            >
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </main>
    {{-- Main End --}}

    {{-- Footer Start --}}
    <footer class="bg-footer mt-25 md:mt-60">
        <div class="flex flex-wrap gap-y-8 px-4 pt-20 pb-20 md:px-24 lg:justify-between">
            <div>
                <div class="space-y-4">
                    <h2 class="font-primary text-3xl font-semibold text-white">ADKARA</h2>
                    <p class="font-primary text-secondary text-[15px] leading-6 font-normal lg:w-90">Our mission is to make fashion accessible, stylish, and comfortable for everyone. We focus on delivering high quality clothing that helps people express their unique style every day.</p>
                </div>
                <div class="mt-8 flex gap-x-2.5">
                    <a href="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 640 640" class="text-secondary transition-colors duration-300 hover:text-white">
                            <path fill="currentColor" d="M320.3 205c-63.5-.2-115.1 51.2-115.3 114.7S256.2 434.8 319.7 435S434.8 383.8 435 320.3S383.8 205.2 320.3 205m-.6 40.4c41.2-.2 74.7 33.1 74.9 74.3s-33.1 74.7-74.3 74.9s-74.7-33.1-74.9-74.3s33.1-74.7 74.3-74.9m93.4-45.1c0-14.8 12-26.8 26.8-26.8s26.8 12 26.8 26.8s-12 26.8-26.8 26.8s-26.8-12-26.8-26.8m129.7 27.2c-1.7-35.9-9.9-67.7-36.2-93.9c-26.2-26.2-58-34.4-93.9-36.2c-37-2.1-147.9-2.1-184.9 0c-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9c1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0c35.9-1.7 67.7-9.9 93.9-36.2c26.2-26.2 34.4-58 36.2-93.9c2.1-37 2.1-147.8 0-184.8M495 452c-7.8 19.6-22.9 34.7-42.6 42.6c-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6c-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6c29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6c11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1" />
                        </svg>
                    </a>
                    <a href="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 640 640" class="text-secondary transition-colors duration-300 hover:text-white">
                            <path fill="currentColor" d="M544.5 273.9c-44 .1-87-13.6-122.8-39.2v178.7c0 33.1-10.1 65.4-29 92.6s-45.6 48-76.6 59.6s-64.8 13.5-96.9 5.3s-60.9-25.9-82.7-50.8s-35.3-56-39-88.9s2.9-66.1 18.6-95.2s40-52.7 69.6-67.7s62.9-20.5 95.7-16v89.9c-15-4.7-31.1-4.6-46 .4s-27.9 14.6-37 27.3s-14 28.1-13.9 43.9s5.2 31 14.5 43.7s22.4 22.1 37.4 26.9s31.1 4.8 46-.1s28-14.4 37.2-27.1s14.2-28.1 14.2-43.8V64h88c-.1 7.4.6 14.9 1.9 22.2c3.1 16.3 9.4 31.9 18.7 45.7s21.3 25.6 35.2 34.6c19.9 13.1 43.2 20.1 67 20.1V274z" />
                        </svg>
                    </a>
                    <a href="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 640 640" class="text-secondary transition-colors duration-300 hover:text-white">
                            <path fill="currentColor" d="M576 320c0-141.4-114.6-256-256-256S64 178.6 64 320c0 120 82.7 220.8 194.2 248.5V398.2h-52.8V320h52.8v-33.7c0-87.1 39.4-127.5 125-127.5c16.2 0 44.2 3.2 55.7 6.4V236c-6-.6-16.5-1-29.6-1c-42 0-58.2 15.9-58.2 57.2V320h83.6l-14.4 78.2H351v175.9C477.8 558.8 576 450.9 576 320" />
                        </svg>
                    </a>
                    <a href="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 640 640" class="text-secondary transition-colors duration-300 hover:text-white">
                            <path fill="currentColor" d="M523.4 215.7c.3 4.5.3 9.1.3 13.6c0 138.7-105.6 298.6-298.6 298.6c-59.5 0-114.7-17.2-161.1-47.1c8.4 1 16.6 1.3 25.3 1.3c49.1 0 94.2-16.6 130.3-44.8c-46.1-1-84.8-31.2-98.1-72.8c6.5 1 13 1.6 19.8 1.6c9.4 0 18.8-1.3 27.6-3.6c-48.1-9.7-84.1-52-84.1-103v-1.3c14 7.8 30.2 12.7 47.4 13.3c-28.3-18.8-46.8-51-46.8-87.4c0-19.5 5.2-37.4 14.3-53c51.7 63.7 129.3 105.3 216.4 109.8c-1.6-7.8-2.6-15.9-2.6-24c0-57.8 46.8-104.9 104.9-104.9c30.2 0 57.5 12.7 76.7 33.1c23.7-4.5 46.5-13.3 66.6-25.3c-7.8 24.4-24.4 44.8-46.1 57.8c21.1-2.3 41.6-8.1 60.4-16.2c-14.3 20.8-32.2 39.3-52.6 54.3" />
                        </svg>
                    </a>
                    <a href="">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 640 640" class="text-secondary transition-colors duration-300 hover:text-white">
                            <path fill="currentColor" d="M581.7 188.1c-6.2-23.7-24.8-42.3-48.3-48.6C490.9 128 320.1 128 320.1 128s-170.8 0-213.4 11.5c-23.5 6.3-42 24.9-48.3 48.6C47 231 47 320.4 47 320.4s0 89.4 11.4 132.3c6.3 23.6 24.8 41.5 48.3 47.8C149.3 512 320.1 512 320.1 512s170.8 0 213.4-11.5c23.5-6.3 42-24.2 48.3-47.8c11.4-42.9 11.4-132.3 11.4-132.3s0-89.4-11.4-132.3zM264.2 401.6V239.2l142.7 81.2z" />
                        </svg>
                    </a>
                </div>
            </div>
            <div class="flex flex-wrap items-start gap-x-20 gap-y-8 md:gap-x-24 lg:gap-x-12">
                <div class="grid gap-y-4">
                    <h6 class="font-primary text-sm font-medium text-white">Menu</h6>
                    <div class="grid gap-y-4">
                        <a
                            href=""
                            class="font-primary text-secondary text-sm font-normal transition-colors duration-300 hover:text-white"
                            >Men</a
                        >
                        <a
                            href=""
                            class="font-primary text-secondary text-sm font-normal transition-colors duration-300 hover:text-white"
                            >Woman</a
                        >
                        <a
                            href=""
                            class="font-primary text-secondary text-sm font-normal transition-colors duration-300 hover:text-white"
                            >Kids</a
                        >
                        <a
                            href=""
                            class="font-primary text-secondary text-sm font-normal transition-colors duration-300 hover:text-white"
                            >Accessories</a
                        >
                    </div>
                </div>
                <div class="grid gap-y-4">
                    <h6 class="font-primary text-sm font-medium text-white">Product</h6>
                    <div class="grid gap-y-4">
                        <a
                            href=""
                            class="font-primary text-secondary text-sm font-normal transition-colors duration-300 hover:text-white"
                            >T'shirts</a
                        >
                        <a
                            href=""
                            class="font-primary text-secondary text-sm font-normal transition-colors duration-300 hover:text-white"
                            >Shirts</a
                        >
                        <a
                            href=""
                            class="font-primary text-secondary text-sm font-normal transition-colors duration-300 hover:text-white"
                            >Outerwear</a
                        >
                        <a
                            href=""
                            class="font-primary text-secondary text-sm font-normal transition-colors duration-300 hover:text-white"
                            >Jeans</a
                        >
                        <a
                            href=""
                            class="font-primary text-secondary text-sm font-normal transition-colors duration-300 hover:text-white"
                            >Trousers</a
                        >
                    </div>
                </div>
                <div class="grid gap-y-4">
                    <h6 class="font-primary text-sm font-medium text-white">About</h6>
                    <div class="grid gap-y-4">
                        <a
                            href=""
                            class="font-primary text-secondary text-sm font-normal transition-colors duration-300 hover:text-white"
                            >Terms & conditions</a
                        >
                        <a
                            href=""
                            class="font-primary text-secondary text-sm font-normal transition-colors duration-300 hover:text-white"
                            >Privacy policy</a
                        >
                    </div>
                </div>
            </div>
        </div>
        <div class="px-24">
            <div class="border-secondary items-center border-t py-7">
                <p class="font-primary text-secondary text-sm font-normal md:text-sm">Copyright © Clothing brand. All rights reserved.</p>
            </div>
        </div>
    </footer>
    {{-- Footer End --}}
    <script>
        const quantityInput = document.getElementById('product-quantity');

        document.querySelectorAll('[data-quantity-action]').forEach((button) => {
            button.addEventListener('click', () => {
                const currentValue = Number.parseInt(quantityInput.value, 10) || 0;
                const change = button.dataset.quantityAction === 'increase' ? 1 : -1;
                quantityInput.value = Math.max(0, currentValue + change);
            });
        });
    </script>
</body>
</html>
