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
        <div class="flex justify-between space-x-10 px-34">
            <div class="w-210 border-r border-neutral-200 pt-10 pr-10 pb-8">
                <h3 class="font-primary text-primary text-xl font-semibold tracking-tight">CARTS</h3>
                <div class="flex space-x-4 border-b border-neutral-200 py-5">
                    <div class="bg-card grid h-26 w-30 place-items-center rounded-xl">
                        <img src="/images/Casual Denim Jacket.webp" alt="" class="h-20 w-full object-scale-down" />
                    </div>
                    <div class="flex w-full justify-between">
                        <div class="mt-4">
                            <h3 class="font-primary text-primary text-lg font-semibold tracking-tight">
                                Casual Denim Jacket
                            </h3>
                            <div class="mt-1.5 flex space-x-4">
                                <div class="flex space-x-1">
                                    <span class="font-primary text-sm font-normal text-zinc-600">Color :</span>
                                    <div class="relative" id="cart-color-picker" data-cart-picker>
                                        <button
                                            type="button"
                                            class="font-primary text-primary flex items-center gap-1 text-sm font-medium"
                                            aria-expanded="false"
                                            aria-controls="cart-color-options"
                                        >
                                            <span data-selected-value>Orange</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                            </svg>
                                        </button>
                                        <div
                                            id="cart-color-options"
                                            class="absolute left-0 z-10 mt-2 hidden min-w-24 rounded-lg bg-white py-1 shadow-lg"
                                            role="listbox"
                                            aria-label="Choose a color"
                                        >
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                Orange
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                Black
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                White
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                Navy
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex space-x-1">
                                    <span class="font-primary text-sm font-normal text-zinc-600">Size :</span>
                                    <div class="relative" id="cart-size-picker" data-cart-picker>
                                        <button
                                            type="button"
                                            class="font-primary text-primary flex items-center gap-1 text-sm font-medium"
                                            aria-expanded="false"
                                            aria-controls="cart-size-options"
                                        >
                                            <span data-selected-value>XL</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                            </svg>
                                        </button>
                                        <div
                                            id="cart-size-options"
                                            class="absolute left-0 z-10 mt-2 hidden min-w-24 rounded-lg bg-white py-1 shadow-lg"
                                            role="listbox"
                                            aria-label="Choose a size"
                                        >
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                S
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                M
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                L
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                XL
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                XXL
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <h3 class="font-primary text-primary text-lg font-semibold tracking-tight">Rp 159.000</h3>
                            <div class="mt-1.5 ml-auto flex w-fit items-center">
                                <button
                                    type="button"
                                    data-quantity-action="decrease"
                                    aria-label="Kurangi quantity"
                                    class="font-primary text-primary h-7 w-7 rounded-full border border-neutral-200 bg-neutral-50 text-lg font-normal"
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
                                    class="font-primary [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none text-primary w-8 appearance-none text-center text-base font-medium outline-none"
                                />
                                <button
                                    type="button"
                                    data-quantity-action="increase"
                                    aria-label="Tambah quantity"
                                    class="font-primary text-primary h-7 w-7 rounded-full border border-neutral-200 bg-neutral-50 text-lg font-normal"
                                >
                                    +
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex space-x-4 border-b border-neutral-200 py-5">
                    <div class="bg-card grid h-26 w-30 place-items-center rounded-xl">
                        <img src="/images/Classic Cotton T-Shirt.webp" alt="" class="h-20 w-full object-scale-down" />
                    </div>
                    <div class="flex w-full justify-between">
                        <div class="mt-4">
                            <h3 class="font-primary text-primary text-lg font-semibold tracking-tight">
                                Classic Cotton T-shirt
                            </h3>
                            <div class="mt-1.5 flex space-x-4">
                                <div class="flex space-x-1">
                                    <span class="font-primary text-sm font-normal text-zinc-600">Color :</span>
                                    <div class="relative" id="cart-color-picker" data-cart-picker>
                                        <button
                                            type="button"
                                            class="font-primary text-primary flex items-center gap-1 text-sm font-medium"
                                            aria-expanded="false"
                                            aria-controls="cart-color-options"
                                        >
                                            <span data-selected-value>Orange</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                            </svg>
                                        </button>
                                        <div
                                            id="cart-color-options"
                                            class="absolute left-0 z-10 mt-2 hidden min-w-24 rounded-lg bg-white py-1 shadow-lg"
                                            role="listbox"
                                            aria-label="Choose a color"
                                        >
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                Orange
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                Black
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                White
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                Navy
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex space-x-1">
                                    <span class="font-primary text-sm font-normal text-zinc-600">Size :</span>
                                    <div class="relative" id="cart-size-picker" data-cart-picker>
                                        <button
                                            type="button"
                                            class="font-primary text-primary flex items-center gap-1 text-sm font-medium"
                                            aria-expanded="false"
                                            aria-controls="cart-size-options"
                                        >
                                            <span data-selected-value>XL</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                            </svg>
                                        </button>
                                        <div
                                            id="cart-size-options"
                                            class="absolute left-0 z-10 mt-2 hidden min-w-24 rounded-lg bg-white py-1 shadow-lg"
                                            role="listbox"
                                            aria-label="Choose a size"
                                        >
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                S
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                M
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                L
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                XL
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                XXL
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <h3 class="font-primary text-primary text-lg font-semibold tracking-tight">Rp 159.000</h3>
                            <div class="mt-1.5 ml-auto flex w-fit items-center">
                                <button
                                    type="button"
                                    data-quantity-action="decrease"
                                    aria-label="Kurangi quantity"
                                    class="font-primary text-primary h-7 w-7 rounded-full border border-neutral-200 bg-neutral-50 text-lg font-normal"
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
                                    class="font-primary [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none text-primary w-8 appearance-none text-center text-base font-medium outline-none"
                                />
                                <button
                                    type="button"
                                    data-quantity-action="increase"
                                    aria-label="Tambah quantity"
                                    class="font-primary text-primary h-7 w-7 rounded-full border border-neutral-200 bg-neutral-50 text-lg font-normal"
                                >
                                    +
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex space-x-4 border-b border-neutral-200 py-5">
                    <div class="bg-card grid h-26 w-30 place-items-center rounded-xl">
                        <img src="/images/Minimalis T-Shirt.webp" alt="" class="h-20 w-full object-scale-down" />
                    </div>
                    <div class="flex w-full justify-between">
                        <div class="mt-4">
                            <h3 class="font-primary text-primary text-lg font-semibold tracking-tight">
                                Minimalis T-shirt
                            </h3>
                            <div class="mt-1.5 flex space-x-4">
                                <div class="flex space-x-1">
                                    <span class="font-primary text-sm font-normal text-zinc-600">Color :</span>
                                    <div class="relative" id="cart-color-picker" data-cart-picker>
                                        <button
                                            type="button"
                                            class="font-primary text-primary flex items-center gap-1 text-sm font-medium"
                                            aria-expanded="false"
                                            aria-controls="cart-color-options"
                                        >
                                            <span data-selected-value>Orange</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                            </svg>
                                        </button>
                                        <div
                                            id="cart-color-options"
                                            class="absolute left-0 z-10 mt-2 hidden min-w-24 rounded-lg bg-white py-1 shadow-lg"
                                            role="listbox"
                                            aria-label="Choose a color"
                                        >
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                Orange
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                Black
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                White
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                Navy
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex space-x-1">
                                    <span class="font-primary text-sm font-normal text-zinc-600">Size :</span>
                                    <div class="relative" id="cart-size-picker" data-cart-picker>
                                        <button
                                            type="button"
                                            class="font-primary text-primary flex items-center gap-1 text-sm font-medium"
                                            aria-expanded="false"
                                            aria-controls="cart-size-options"
                                        >
                                            <span data-selected-value>XL</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                            </svg>
                                        </button>
                                        <div
                                            id="cart-size-options"
                                            class="absolute left-0 z-10 mt-2 hidden min-w-24 rounded-lg bg-white py-1 shadow-lg"
                                            role="listbox"
                                            aria-label="Choose a size"
                                        >
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                S
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                M
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                L
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                XL
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                XXL
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <h3 class="font-primary text-primary text-lg font-semibold tracking-tight">Rp 159.000</h3>
                            <div class="mt-1.5 ml-auto flex w-fit items-center">
                                <button
                                    type="button"
                                    data-quantity-action="decrease"
                                    aria-label="Kurangi quantity"
                                    class="font-primary text-primary h-7 w-7 rounded-full border border-neutral-200 bg-neutral-50 text-lg font-normal"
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
                                    class="font-primary [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none text-primary w-8 appearance-none text-center text-base font-medium outline-none"
                                />
                                <button
                                    type="button"
                                    data-quantity-action="increase"
                                    aria-label="Tambah quantity"
                                    class="font-primary text-primary h-7 w-7 rounded-full border border-neutral-200 bg-neutral-50 text-lg font-normal"
                                >
                                    +
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex space-x-4 border-b border-neutral-200 py-5">
                    <div class="bg-card grid h-26 w-30 place-items-center rounded-xl">
                        <img src="/images/Slim Fit Blue Jeans.webp" alt="" class="h-20 w-full object-scale-down" />
                    </div>
                    <div class="flex w-full justify-between">
                        <div class="mt-4">
                            <h3 class="font-primary text-primary text-lg font-semibold tracking-tight">
                                Slim Fit Blue Jeans
                            </h3>
                            <div class="mt-1.5 flex space-x-4">
                                <div class="flex space-x-1">
                                    <span class="font-primary text-sm font-normal text-zinc-600">Color :</span>
                                    <div class="relative" id="cart-color-picker" data-cart-picker>
                                        <button
                                            type="button"
                                            class="font-primary text-primary flex items-center gap-1 text-sm font-medium"
                                            aria-expanded="false"
                                            aria-controls="cart-color-options"
                                        >
                                            <span data-selected-value>Orange</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                            </svg>
                                        </button>
                                        <div
                                            id="cart-color-options"
                                            class="absolute left-0 z-10 mt-2 hidden min-w-24 rounded-lg bg-white py-1 shadow-lg"
                                            role="listbox"
                                            aria-label="Choose a color"
                                        >
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                Orange
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                Black
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                White
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                Navy
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex space-x-1">
                                    <span class="font-primary text-sm font-normal text-zinc-600">Size :</span>
                                    <div class="relative" id="cart-size-picker" data-cart-picker>
                                        <button
                                            type="button"
                                            class="font-primary text-primary flex items-center gap-1 text-sm font-medium"
                                            aria-expanded="false"
                                            aria-controls="cart-size-options"
                                        >
                                            <span data-selected-value>XL</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                            </svg>
                                        </button>
                                        <div
                                            id="cart-size-options"
                                            class="absolute left-0 z-10 mt-2 hidden min-w-24 rounded-lg bg-white py-1 shadow-lg"
                                            role="listbox"
                                            aria-label="Choose a size"
                                        >
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                S
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                M
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                L
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                XL
                                            </button>
                                            <button
                                                type="button"
                                                class="block w-full px-3 py-2 text-left text-sm text-zinc-600 hover:bg-zinc-100"
                                                role="option"
                                            >
                                                XXL
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <h3 class="font-primary text-primary text-lg font-semibold tracking-tight">Rp 159.000</h3>
                            <div class="mt-1.5 ml-auto flex w-fit items-center">
                                <button
                                    type="button"
                                    data-quantity-action="decrease"
                                    aria-label="Kurangi quantity"
                                    class="font-primary text-primary h-7 w-7 rounded-full border border-neutral-200 bg-neutral-50 text-lg font-normal"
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
                                    class="font-primary [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none text-primary w-8 appearance-none text-center text-base font-medium outline-none"
                                />
                                <button
                                    type="button"
                                    data-quantity-action="increase"
                                    aria-label="Tambah quantity"
                                    class="font-primary text-primary h-7 w-7 rounded-full border border-neutral-200 bg-neutral-50 text-lg font-normal"
                                >
                                    +
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="min-w-0 flex-1 pt-10">
                <h3 class="font-primary text-primary text-xl font-semibold tracking-tight">SUMMARY</h3>
                <div class="mt-5 rounded-2xl border border-neutral-200">
                    <div class="border-b border-dashed border-neutral-200 px-3.5 py-3">
                        <div class="space-y-1.5">
                            <div class="flex justify-between">
                                <p class="font-primary text-sm font-normal tracking-tight text-zinc-600">Total items</p>
                                <p class="font-primary text-primary text-sm font-medium tracking-tight">2 Items</p>
                            </div>
                            <div class="flex justify-between">
                                <p class="font-primary text-sm font-normal tracking-tight text-zinc-600">Sub total</p>
                                <p class="font-primary text-primary text-sm font-medium tracking-tight">Rp 459.000</p>
                            </div>
                            <div class="flex justify-between">
                                <p class="font-primary text-sm font-normal tracking-tight text-zinc-600">Est. Delivery</p>
                                <p class="font-primary text-primary text-sm font-medium tracking-tight">Rp 55.000</p>
                            </div>
                        </div>
                    </div>
                    <div class="border-b border-dashed border-neutral-200 px-3.5 py-3">
                        <div class="space-y-1.5">
                            <div class="flex justify-between">
                                <p class="font-primary text-sm font-normal tracking-tight text-zinc-600">Taxes</p>
                                <p class="font-primary text-sm font-medium tracking-tight text-red-600">Rp 55.000</p>
                            </div>
                            <div class="flex justify-between">
                                <p class="font-primary text-sm font-normal tracking-tight text-zinc-600">Discount</p>
                                <p class="font-primary text-sm font-medium tracking-tight text-green-600">Rp 0</p>
                            </div>
                        </div>
                    </div>
                    <div class="px-3.5 py-3">
                        <div class="flex justify-between">
                            <h4 class="font-primary text-base font-medium tracking-tight text-zinc-600">
                                Final Payment
                            </h4>
                            <p class="font-primary text-primary text-base font-medium tracking-tight">Rp 569.000</p>
                        </div>
                    </div>
                    <div class="rounded-b-2xl border-t border-neutral-200 bg-neutral-50 px-3.5 py-3">
                        <div
                            class="flex items-center justify-between rounded-full border border-neutral-200 bg-white py-1.5 pr-1.5 pl-5"
                        >
                            <input
                                type="text"
                                placeholder="Enter promo code"
                                class="font-primary border-0 bg-transparent text-base font-normal tracking-tight text-zinc-600 outline-none placeholder:text-zinc-600"
                            />
                            <button
                                class="font-primary bg-primary rounded-full px-4 py-2 text-base font-normal text-white"
                            >
                                APPLY
                            </button>
                        </div>
                    </div>
                </div>
                <div class="mt-6 flex flex-col gap-3">
                    <button
                        class="font-primary bg-primary w-full cursor-pointer rounded-[14px] py-3 text-base font-normal text-white transition-colors duration-200 hover:border-black/85 hover:bg-black/85"
                    >
                        Checkout
                    </button>
                    <button
                        class="font-primary text-primary w-full cursor-pointer rounded-[14px] border border-neutral-200 bg-neutral-50 py-3 text-base font-normal transition-colors duration-200 hover:border-neutral-300 hover:bg-neutral-100"
                    >
                        Member Checkout
                    </button>
                </div>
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
        document.querySelectorAll('[data-cart-picker]').forEach((picker) => {
            const toggle = picker.querySelector('button[aria-controls]');
            const options = picker.querySelector('[role="listbox"]');
            const selectedValue = picker.querySelector('[data-selected-value]');

            toggle.addEventListener('click', () => {
                const isOpen = toggle.getAttribute('aria-expanded') === 'true';
                toggle.setAttribute('aria-expanded', String(!isOpen));
                options.classList.toggle('hidden', isOpen);
            });

            options.addEventListener('click', (event) => {
                const option = event.target.closest('[role="option"]');
                if (!option) return;

                selectedValue.textContent = option.textContent.trim();
                toggle.setAttribute('aria-expanded', 'false');
                options.classList.add('hidden');
            });
        });
    </script>
</body>
</html>
