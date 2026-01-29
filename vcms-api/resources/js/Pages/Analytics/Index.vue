<template>
  <MainLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-3xl font-bold text-gray-900">Analytics</h1>
        <p class="text-gray-600">System performance and statistics</p>
      </div>

      <!-- Key Metrics -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
          <p class="text-gray-600 text-sm mb-2">Total Clampings</p>
          <p class="text-4xl font-bold text-blue-600">0</p>
          <p class="text-gray-600 text-xs mt-2">This month</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
          <p class="text-gray-600 text-sm mb-2">Total Revenue</p>
          <p class="text-4xl font-bold text-green-600">₱0</p>
          <p class="text-gray-600 text-xs mt-2">Collected</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
          <p class="text-gray-600 text-sm mb-2">Success Rate</p>
          <p class="text-4xl font-bold text-purple-600">0%</p>
          <p class="text-gray-600 text-xs mt-2">Payments</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
          <p class="text-gray-600 text-sm mb-2">Active Users</p>
          <p class="text-4xl font-bold text-orange-600">0</p>
          <p class="text-gray-600 text-xs mt-2">Online</p>
        </div>
      </div>

      <!-- Charts Section -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Revenue Chart -->
        <div class="bg-white rounded-lg shadow p-6">
          <h2 class="text-xl font-bold text-gray-900 mb-4">Revenue Trend</h2>
          <div class="h-64 flex items-center justify-center text-gray-500">
            <p>Chart will display revenue trends</p>
          </div>
        </div>

        <!-- Violation Types -->
        <div class="bg-white rounded-lg shadow p-6">
          <h2 class="text-xl font-bold text-gray-900 mb-4">Violation Types</h2>
          <div class="space-y-3">
            <div class="flex justify-between items-center">
              <span class="text-gray-700">Illegal Parking</span>
              <span class="text-2xl font-bold text-blue-600">0</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-gray-700">Expired Meter</span>
              <span class="text-2xl font-bold text-yellow-600">0</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-gray-700">No Parking Zone</span>
              <span class="text-2xl font-bold text-red-600">0</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Enforcer Performance -->
      <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Top Enforcers</h2>
        <table class="w-full">
          <thead class="border-b">
            <tr>
              <th class="px-4 py-2 text-left text-sm font-semibold text-gray-900">Enforcer</th>
              <th class="px-4 py-2 text-left text-sm font-semibold text-gray-900">Clampings</th>
              <th class="px-4 py-2 text-left text-sm font-semibold text-gray-900">Revenue</th>
              <th class="px-4 py-2 text-left text-sm font-semibold text-gray-900">Efficiency</th>
            </tr>
          </thead>
          <tbody>
            <tr class="border-b hover:bg-gray-50">
              <td colspan="4" class="px-4 py-8 text-center text-gray-500">
                No data available
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue'

defineProps({
  auth: Object,
})
</script>
