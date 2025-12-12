<template>
  <Layout>
    <Head title="About Us - HardwareHub" />
    
    <div class="space-y-12">
      <!-- Header -->
      <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ title || 'About HardwareHub' }}</h1>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
          Family-owned hardware store offering tools, parts and expert advice for every project.
        </p>
      </div>

      <!-- About Section -->
      <section class="bg-white rounded-lg shadow-lg p-12">
        <div class="grid md:grid-cols-2 gap-12 items-center">
          <div>
            <h2 class="text-3xl font-bold mb-6 text-gray-900">Who We Are</h2>
            <p class="text-gray-600 mb-4 leading-relaxed">
              HardwareHub has served the local community for decades, supplying trusted tools and parts to homeowners and professionals alike.
            </p>
            <p class="text-gray-600 mb-4 leading-relaxed">
              Our knowledgeable staff provide practical advice to help you choose the right product and complete your projects safely.
            </p>
            <p class="text-gray-600 leading-relaxed">
              Whether you need a single screw or a full set of power tools, we pride ourselves on friendly service and fair pricing.
            </p>
          </div>
          <div class="bg-gradient-to-br from-indigo-600 to-purple-600 rounded-lg p-8 text-white">
            <div class="space-y-6">
              <div>
                <div class="text-3xl font-bold">40+</div>
                <p>Years Serving the Community</p>
              </div>
              <div>
                <div class="text-3xl font-bold">2k+</div>
                <p>Products Available</p>
              </div>
              <div>
                <div class="text-3xl font-bold">99%</div>
                <p>Customer Satisfaction</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Mission & Vision -->
      <div class="grid md:grid-cols-2 gap-8">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-lg shadow-lg p-8">
          <h3 class="text-2xl font-bold mb-4">Our Mission</h3>
          <p class="leading-relaxed">
            {{ mission || 'Provide quality hardware, fair prices, and expert support to every customer.' }}
          </p>
        </div>
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-lg shadow-lg p-8">
          <h3 class="text-2xl font-bold mb-4">Our Vision</h3>
          <p class="leading-relaxed">
            {{ vision || 'Be the go-to local resource for tools, parts and know-how.' }}
          </p>
        </div>
      </div>

      <!-- Core Values -->
      <section>
        <h2 class="text-3xl font-bold mb-8 text-gray-900 text-center">Our Core Values</h2>
        <div class="grid md:grid-cols-4 gap-6">
          <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
            <div class="text-4xl mb-4">🔧</div>
            <h4 class="text-lg font-semibold mb-2 text-gray-900">Quality</h4>
            <p class="text-gray-600">We stock reliable products built to last.</p>
          </div>
          <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
            <div class="text-4xl mb-4">🤝</div>
            <h4 class="text-lg font-semibold mb-2 text-gray-900">Service</h4>
            <p class="text-gray-600">Friendly, local support and expert advice.</p>
          </div>
          <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
            <div class="text-4xl mb-4">⚒️</div>
            <h4 class="text-lg font-semibold mb-2 text-gray-900">Expertise</h4>
            <p class="text-gray-600">Knowledgeable staff to help you finish the job.</p>
          </div>
          <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
            <div class="text-4xl mb-4">📦</div>
            <h4 class="text-lg font-semibold mb-2 text-gray-900">Availability</h4>
            <p class="text-gray-600">Wide selection and fast order turnaround.</p>
          </div>
        </div>
      </section>

      <!-- Team Section -->
      <section class="bg-white rounded-lg shadow-lg p-12">
        <h2 class="text-3xl font-bold mb-8 text-gray-900 text-center">Our Team</h2>
        <p class="text-center text-gray-600 mb-8 max-w-2xl mx-auto">
          Our experienced team includes certified technicians and helpful retail staff.
        </p>
        <div class="grid md:grid-cols-3 gap-8">
          <div class="text-center">
            <div class="bg-indigo-600 rounded-full w-24 h-24 mx-auto mb-4 flex items-center justify-center text-white text-3xl">👨‍🔧</div>
            <h4 class="text-lg font-semibold text-gray-900">Alan Roberts</h4>
            <p class="text-gray-600">Store Manager</p>
          </div>
          <div class="text-center">
            <div class="bg-indigo-600 rounded-full w-24 h-24 mx-auto mb-4 flex items-center justify-center text-white text-3xl">🧑‍🔧</div>
            <h4 class="text-lg font-semibold text-gray-900">Maria Lopez</h4>
            <p class="text-gray-600">Head Technician</p>
          </div>
          <div class="text-center">
            <div class="bg-indigo-600 rounded-full w-24 h-24 mx-auto mb-4 flex items-center justify-center text-white text-3xl">🧾</div>
            <h4 class="text-lg font-semibold text-gray-900">Sam Patel</h4>
            <p class="text-gray-600">Customer Service</p>
          </div>
        </div>
      </section>

      <!-- CTA -->
      <section class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg shadow-lg p-12 text-center">
        <h2 class="text-2xl font-bold mb-4">Visit Our Store or Call Us</h2>
        <Link href="/contact" class="bg-white text-indigo-600 px-8 py-3 rounded-lg hover:bg-gray-100 transition font-semibold inline-block">
          Contact HardwareHub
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
  mission: String,
  vision: String,
})
</script>
