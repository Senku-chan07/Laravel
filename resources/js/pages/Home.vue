<template>
  <Layout>
    <Head title="Home - HardwareHub" />
    
    <div class="space-y-16">
      <!-- Hero Section -->
      <section class="text-center py-20">
        <h1 class="text-5xl font-bold text-gray-900 mb-6">Welcome to HardwareHub</h1>
        <p class="text-2xl text-gray-600 mb-8">
          Your one-stop shop for tools, parts, and expert advice.
        </p>
        <div class="space-x-4">
          <Link href="/services" class="bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition inline-block">
            Shop Products
          </Link>
          <Link href="/contact" class="bg-white text-indigo-600 border-2 border-indigo-600 px-8 py-3 rounded-lg hover:bg-indigo-50 transition inline-block">
            Contact Us
          </Link>
        </div>
      </section>

      <!-- Categories Section -->
      <section class="grid md:grid-cols-3 gap-8">
        <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition">
          <div class="text-4xl mb-4">🔧</div>
          <h3 class="text-xl font-semibold mb-2">Hand & Power Tools</h3>
          <p class="text-gray-600">Quality drills, saws, wrenches and more from trusted brands.</p>
        </div>
        <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition">
          <div class="text-4xl mb-4">🧰</div>
          <h3 class="text-xl font-semibold mb-2">Fasteners & Fixings</h3>
          <p class="text-gray-600">Screws, bolts, anchors and adhesives for every project.</p>
        </div>
        <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition">
          <div class="text-4xl mb-4">💡</div>
          <h3 class="text-xl font-semibold mb-2">Electrical & Lighting</h3>
          <p class="text-gray-600">Cables, switches, bulbs and wiring accessories.</p>
        </div>
      </section>

      <!-- Highlights Section -->
      <section class="bg-white rounded-lg shadow-lg p-12">
        <div class="grid md:grid-cols-4 gap-8 text-center">
          <div>
            <div class="text-4xl font-bold text-indigo-600 mb-2">2k+</div>
            <p class="text-gray-600">Products In Stock</p>
          </div>
          <div>
            <div class="text-4xl font-bold text-indigo-600 mb-2">30+</div>
            <p class="text-gray-600">Brands Carried</p>
          </div>
          <div>
            <div class="text-4xl font-bold text-indigo-600 mb-2">50+</div>
            <p class="text-gray-600">Years Combined Experience</p>
          </div>
          <div>
            <div class="text-4xl font-bold text-indigo-600 mb-2">4.9★</div>
            <p class="text-gray-600">Customer Rating</p>
          </div>
        </div>
      </section>

      <!-- Call to Action -->
      <section class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg shadow-lg p-12 text-center">
        <h2 class="text-3xl font-bold mb-4">Ready for Your Next Project?</h2>
        <p class="text-xl mb-6">Find the parts and tools you need with expert advice from our team.</p>
        <Link href="/services" class="bg-white text-indigo-600 px-8 py-3 rounded-lg hover:bg-gray-100 transition font-semibold inline-block">
          Browse Catalog
        </Link>
      </section>
    </div>
  </Layout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
import Layout from '@/layouts/Layout.vue'

defineProps({
  title: String,
})
</script>
