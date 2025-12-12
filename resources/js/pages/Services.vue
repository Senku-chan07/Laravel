<template>
  <Layout>
    <Head title="Services - HardwareHub" />
    
    <div class="space-y-12">
      <!-- Header -->
      <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ title || 'Our Services' }}</h1>
        <p class="text-xl text-gray-600">
          From repairs to custom cutting and tool hire — we support your projects.
        </p>
      </div>

      <!-- Services Grid -->
      <div class="grid md:grid-cols-2 gap-8">
        <div class="bg-white rounded-lg shadow-lg hover:shadow-xl transition overflow-hidden">
          <div class="p-8">
            <div class="text-5xl mb-4">🔑</div>
            <h3 class="text-2xl font-semibold mb-3 text-gray-900">Key Cutting & Locksmithing</h3>
            <p class="text-gray-600 mb-6">Fast, precise key cutting and basic locksmith services for homes and businesses.</p>
            <Link href="/contact" class="inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
              Learn More
            </Link>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg hover:shadow-xl transition overflow-hidden">
          <div class="p-8">
            <div class="text-5xl mb-4">🛠️</div>
            <h3 class="text-2xl font-semibold mb-3 text-gray-900">Tool Hire & Repairs</h3>
            <p class="text-gray-600 mb-6">Short-term tool hire and professional repair services for power tools and equipment.</p>
            <Link href="/contact" class="inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
              Learn More
            </Link>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg hover:shadow-xl transition overflow-hidden">
          <div class="p-8">
            <div class="text-5xl mb-4">📦</div>
            <h3 class="text-2xl font-semibold mb-3 text-gray-900">Custom Orders & Delivery</h3>
            <p class="text-gray-600 mb-6">Order uncommon parts and get them delivered or reserved for pickup.</p>
            <Link href="/contact" class="inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
              Learn More
            </Link>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg hover:shadow-xl transition overflow-hidden">
          <div class="p-8">
            <div class="text-5xl mb-4">🔌</div>
            <h3 class="text-2xl font-semibold mb-3 text-gray-900">Electrical Supplies & Advice</h3>
            <p class="text-gray-600 mb-6">Everything from switches to wiring with knowledgeable staff to advise you.</p>
            <Link href="/contact" class="inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
              Learn More
            </Link>
          </div>
        </div>
      </div>

      <!-- Why Choose Us -->
      <section class="mt-16">
        <h2 class="text-3xl font-bold mb-8 text-gray-900">Why Choose Our Services?</h2>
        <div class="grid md:grid-cols-2 gap-8">
          <div class="space-y-6">
            <div class="flex items-start space-x-4">
              <div class="text-2xl">✓</div>
              <div>
                <h4 class="text-lg font-semibold text-gray-900">Trusted Brands</h4>
                <p class="text-gray-600">We stock reliable brands with warranty and spare parts.</p>
              </div>
            </div>
            <div class="flex items-start space-x-4">
              <div class="text-2xl">✓</div>
              <div>
                <h4 class="text-lg font-semibold text-gray-900">Skilled Technicians</h4>
                <p class="text-gray-600">Experienced staff for repairs, diagnostics and advice.</p>
              </div>
            </div>
            <div class="flex items-start space-x-4">
              <div class="text-2xl">✓</div>
              <div>
                <h4 class="text-lg font-semibold text-gray-900">Fast Turnaround</h4>
                <p class="text-gray-600">We aim to get you back to work quickly.</p>
              </div>
            </div>
          </div>
          <div class="space-y-6">
            <div class="flex items-start space-x-4">
              <div class="text-2xl">✓</div>
              <div>
                <h4 class="text-lg font-semibold text-gray-900">Competitive Pricing</h4>
                <p class="text-gray-600">Great value without compromising on quality.</p>
              </div>
            </div>
            <div class="flex items-start space-x-4">
              <div class="text-2xl">✓</div>
              <div>
                <h4 class="text-lg font-semibold text-gray-900">Local Pickup</h4>
                <p class="text-gray-600">Reserve online and collect in-store the same day.</p>
              </div>
            </div>
            <div class="flex items-start space-x-4">
              <div class="text-2xl">✓</div>
              <div>
                <h4 class="text-lg font-semibold text-gray-900">Customer Support</h4>
                <p class="text-gray-600">Friendly, knowledgeable staff ready to help.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- CTA -->
      <section class="bg-indigo-600 text-white rounded-lg p-12 text-center">
        <h2 class="text-2xl font-bold mb-4">Need Parts or Repairs?</h2>
        <Link href="/contact" class="bg-white text-indigo-600 px-8 py-2 rounded-lg hover:bg-gray-100 transition font-semibold inline-block">
          Contact Our Team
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
  services: Array,
})
</script>
