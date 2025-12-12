<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <Link href="/" class="text-2xl font-bold text-indigo-600">
            HardwareHub
          </Link>
          <div class="space-x-6 flex items-center">
            <Link href="/" class="text-gray-600 hover:text-indigo-600 transition">
              Home
            </Link>
            <Link href="/services" class="text-gray-600 hover:text-indigo-600 transition">
              Services
            </Link>
            <Link href="/about" class="text-gray-600 hover:text-indigo-600 transition">
              About
            </Link>
            <Link href="/contact" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
              Contact
            </Link>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <slot />
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
          <div class="grid grid-cols-3 gap-8 mb-8">
          <div>
            <h3 class="text-lg font-semibold mb-4">HardwareHub</h3>
            <p class="text-gray-400">Quality tools, parts, and expert advice for every project.</p>
          </div>
          <div>
            <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
            <ul class="space-y-2 text-gray-400">
              <li><Link href="/" class="hover:text-white">Home</Link></li>
              <li><Link href="/services" class="hover:text-white">Services</Link></li>
              <li><Link href="/about" class="hover:text-white">About</Link></li>
            </ul>
          </div>
          <div>
            <h4 class="text-lg font-semibold mb-4">Contact</h4>
            <p class="text-gray-400">Email: info@hardwarehub.example</p>
            <p class="text-gray-400">Phone: (555) 987-6543</p>
          </div>
        </div>
        <div class="border-t border-gray-700 pt-8 text-center text-gray-400">
          <p>&copy; 2025 HardwareHub. All rights reserved.</p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
</script>

<style scoped>
/* Smooth transitions */
a {
  transition: all 0.3s ease;
}
</style>
