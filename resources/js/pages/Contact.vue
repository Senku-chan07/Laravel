<template>
  <Layout>
    <Head title="Contact Us - HardwareHub" />
    
    <div class="space-y-12">
      <!-- Header -->
      <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ title || 'Contact HardwareHub' }}</h1>
        <p class="text-xl text-gray-600">
          Have a question about parts, repairs or orders? Reach out and we'll help.
        </p>
      </div>

      <div class="grid md:grid-cols-3 gap-8 mb-12">
        <!-- Contact Info Cards -->
        <div class="bg-white rounded-lg shadow-lg p-6 text-center">
          <div class="text-4xl mb-4">📧</div>
          <h3 class="text-lg font-semibold mb-2 text-gray-900">Email</h3>
          <p class="text-gray-600">info@hardwarehub.example</p>
          <p class="text-gray-600">orders@hardwarehub.example</p>
        </div>
        <div class="bg-white rounded-lg shadow-lg p-6 text-center">
          <div class="text-4xl mb-4">📞</div>
          <h3 class="text-lg font-semibold mb-2 text-gray-900">Phone</h3>
          <p class="text-gray-600">(555) 987-6543</p>
          <p class="text-gray-600">Mon-Fri 8am-6pm</p>
        </div>
        <div class="bg-white rounded-lg shadow-lg p-6 text-center">
          <div class="text-4xl mb-4">📍</div>
          <h3 class="text-lg font-semibold mb-2 text-gray-900">Address</h3>
          <p class="text-gray-600">456 Hardware Lane</p>
          <p class="text-gray-600">Anytown, USA</p>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="max-w-2xl mx-auto">
        <div v-if="message" class="bg-green-50 border border-green-200 text-green-700 px-4 py-4 rounded-lg mb-6">
          {{ message }}
        </div>
        
        <form @submit.prevent="submitForm" class="bg-white rounded-lg shadow-lg p-8 space-y-6">
          <div>
            <label for="name" class="block text-sm font-medium text-gray-900 mb-2">
              Full Name
            </label>
            <input
              id="name"
              v-model="form.name"
              type="text"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
              placeholder="Your name"
            />
          </div>

          <div>
            <label for="email" class="block text-sm font-medium text-gray-900 mb-2">
              Email Address
            </label>
            <input
              id="email"
              v-model="form.email"
              type="email"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
              placeholder="your@email.com"
            />
          </div>

          <div>
            <label for="phone" class="block text-sm font-medium text-gray-900 mb-2">
              Phone Number
            </label>
            <input
              id="phone"
              v-model="form.phone"
              type="tel"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
              placeholder="(555) 000-0000"
            />
          </div>

          <div>
            <label for="subject" class="block text-sm font-medium text-gray-900 mb-2">
              Subject
            </label>
            <select
              id="subject"
              v-model="form.subject"
              required
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
            >
              <option value="">Select a subject</option>
              <option value="inquiry">General Inquiry</option>
              <option value="support">Support Request</option>
              <option value="quote">Request a Quote</option>
              <option value="partnership">Partnership Opportunity</option>
            </select>
          </div>

          <div>
            <label for="message" class="block text-sm font-medium text-gray-900 mb-2">
              Message
            </label>
            <textarea
              id="message"
              v-model="form.message"
              required
              rows="6"
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent"
              placeholder="Tell us about your project..."
            ></textarea>
          </div>

          <div class="flex items-center space-x-2">
            <input
              id="agree"
              v-model="form.agree"
              type="checkbox"
              required
              class="w-4 h-4 text-indigo-600"
            />
            <label for="agree" class="text-sm text-gray-600">
              I agree to the terms and privacy policy
            </label>
          </div>

          <button
            type="submit"
            :disabled="loading"
            class="w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition font-semibold disabled:opacity-50"
          >
            {{ loading ? 'Sending...' : 'Send Message' }}
          </button>
        </form>
      </div>

      <!-- Additional Info -->
      <section class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg shadow-lg p-12">
        <h2 class="text-2xl font-bold mb-4">Quick Response Time</h2>
        <p class="mb-2">✓ We typically respond within 24 hours</p>
        <p class="mb-2">✓ Free consultation for all inquiries</p>
        <p>✓ No obligation to move forward</p>
      </section>
    </div>
  </Layout>
</template>

<script setup>
import { Head } from '@inertiajs/vue3'
import { useForm } from '@inertiajs/vue3'
import Layout from '@/layouts/Layout.vue'
import { reactive, ref } from 'vue'

defineProps({
  title: String,
  message: String,
})

const loading = ref(false)

const form = reactive({
  name: '',
  email: '',
  phone: '',
  subject: '',
  message: '',
  agree: false,
})

const submitForm = async () => {
  loading.value = true
  try {
    // Simulate form submission
    await new Promise(resolve => setTimeout(resolve, 1000))
    // In a real app, you would send this to your backend
    form.name = ''
    form.email = ''
    form.phone = ''
    form.subject = ''
    form.message = ''
    form.agree = false
  } finally {
    loading.value = false
  }
}
</script>
