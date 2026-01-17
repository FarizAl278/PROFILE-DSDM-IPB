<header class="fixed w-full z-90 top-0 start-0">
  {{-- Desktop Navbar - Hidden on mobile (md and up only) --}}
  <div class="hidden md:block">
    <nav class="bg-neutral-primary">
      <div class="flex flex-wrap justify-between items-center mx-auto max-w-screen-xl p-4">
        <a href="https://flowbite.com" class="flex items-center space-x-3 rtl:space-x-reverse">
          <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
          <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">Flowbite</span>
        </a>
        <div class="flex items-center space-x-6 rtl:space-x-reverse">
          <a href="tel:5541251234" class="text-sm text-body hover:underline">(555) 412-1234</a>
          <a href="#" class="text-sm font-medium text-fg-brand hover:underline">Login</a>
        </div>
      </div>
    </nav>
    <nav class="bg-neutral-secondary-soft border-y border-default">
      <div class="max-w-screen-xl px-4 py-3 mx-auto">
        <div class="flex items-center">
          <ul class="flex flex-row font-medium mt-0 space-x-8 rtl:space-x-reverse text-sm">
            <li>
              <a href="#" class="text-heading hover:underline" aria-current="page">Home</a>
            </li>
            <li>
              <a href="#" class="text-heading hover:underline">Company</a>
            </li>
            <li>
              <a href="#" class="text-heading hover:underline">Team</a>
            </li>
            <li>
              <a href="#" class="text-heading hover:underline">Features</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </div>

  {{-- Mobile Navbar - Hidden on desktop (below md) --}}
  <nav class="bg-neutral-secondary-soft md:hidden border-b border-default">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
      <a href="#" class="flex items-center space-x-3 rtl:space-x-reverse">
        <img src="https://flowbite.com/docs/images/logo.svg" class="h-7" alt="Flowbite Logo" />
        <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">Flowbite</span>
      </a>
      <button id="navbar-toggle" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-body rounded-base hover:bg-neutral-tertiary hover:text-heading focus:outline-none focus:ring-2 focus:ring-neutral-tertiary">
        <span class="sr-only">Open main menu</span>
        <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
          <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h14"/>
        </svg>
      </button>
      <div class="hidden w-full" id="navbar-hamburger ">
        <ul class="flex flex-col font-medium mt-4 pt-4 bg-neutral-secondary-soft space-y-2 border-t border-default">
          <li>
            <a href="#" class="block py-2 px-3 text-fg-brand rounded" aria-current="page">Home</a>
          </li>
          <li>
            <a href="#" class="block py-2 px-3 text-heading rounded hover:bg-neutral-tertiary">Company</a>
          </li>
          <li>
            <a href="#" class="block py-2 px-3 text-heading rounded hover:bg-neutral-tertiary">Team</a>
          </li>
          <li>
            <a href="#" class="block py-2 px-3 text-heading rounded hover:bg-neutral-tertiary">Features</a>
          </li>
          <li class="pt-2 border-t border-default">
            <a href="tel:5541251234" class="block py-2 px-3 text-body hover:underline">(555) 412-1234</a>
          </li>
          <li>
            <a href="#" class="block py-2 px-3 text-fg-brand font-medium hover:underline">Login</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>
