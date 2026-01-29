<template>
  <MainLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard</h1>
        <p class="text-gray-600">Welcome to VCMS Admin Panel</p>
      </div>

      <!-- Stats Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Clamping Records -->
        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="text-4xl font-bold text-blue-600">0</div>
            <div class="ml-4">
              <p class="text-gray-600 text-sm">Clamping Records</p>
              <p class="text-gray-900 font-medium">This Month</p>
            </div>
          </div>
          <Link href="/clampings" class="mt-4 inline-block text-blue-600 hover:text-blue-800 font-medium">
            View all →
          </Link>
        </div>

        <!-- Pending Payments -->
        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="text-4xl font-bold text-yellow-600">0</div>
            <div class="ml-4">
              <p class="text-gray-600 text-sm">Pending Payments</p>
              <p class="text-gray-900 font-medium">Awaiting Confirmation</p>
            </div>
          </div>
          <Link href="/payments" class="mt-4 inline-block text-blue-600 hover:text-blue-800 font-medium">
            View all →
          </Link>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="text-4xl font-bold text-green-600">₱0</div>
            <div class="ml-4">
              <p class="text-gray-600 text-sm">Total Revenue</p>
              <p class="text-gray-900 font-medium">Collected Fines</p>
            </div>
          </div>
          <Link href="/analytics" class="mt-4 inline-block text-blue-600 hover:text-blue-800 font-medium">
            View analytics →
          </Link>
        </div>

        <!-- Active Enforcers -->
        <div class="bg-white rounded-lg shadow p-6">
          <div class="flex items-center">
            <div class="text-4xl font-bold text-purple-600">0</div>
            <div class="ml-4">
              <p class="text-gray-600 text-sm">Active Enforcers</p>
              <p class="text-gray-900 font-medium">Online Now</p>
            </div>
          </div>
          <Link href="/users" class="mt-4 inline-block text-blue-600 hover:text-blue-800 font-medium">
            View all →
          </Link>
        </div>
      </div>

      <!-- Recent Activity -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Clampings -->
        <div class="bg-white rounded-lg shadow p-6">
          <h2 class="text-xl font-bold text-gray-900 mb-4">Recent Clampings</h2>
          <div class="text-center py-8 text-gray-500">
            <p>No recent clampings</p>
          </div>
          <Link href="/clampings" class="mt-4 inline-block text-blue-600 hover:text-blue-800 font-medium">
            New clamping record →
          </Link>
        </div>

        <!-- System Status -->
        <div class="bg-white rounded-lg shadow p-6">
          <h2 class="text-xl font-bold text-gray-900 mb-4">System Status</h2>
          <div class="space-y-4">
            <div class="flex justify-between items-center">
              <span class="text-gray-700">API Server</span>
              <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">✓ Online</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-gray-700">Database</span>
              <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">✓ Connected</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-gray-700">Web Dashboard</span>
              <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">✓ Running</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue'
import { Link } from '@inertiajs/vue3'

defineProps({
  auth: Object,
})
</script>
