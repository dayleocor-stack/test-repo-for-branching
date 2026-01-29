<template>
  <MainLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex justify-between items-center bg-white rounded-lg shadow p-6">
        <div>
          <h1 class="text-3xl font-bold text-gray-900">Clamping Records</h1>
          <p class="text-gray-600">Manage vehicle clamping incidents</p>
        </div>
        <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
          + New Record
        </button>
      </div>

      <!-- Filter -->
      <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <input
            type="text"
            placeholder="Search plate..."
            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
          />
          <select class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            <option>All Status</option>
            <option>Recorded</option>
            <option>Clamped</option>
            <option>Released</option>
            <option>Paid</option>
          </select>
          <select class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            <option>All Violations</option>
            <option>Illegal Parking</option>
            <option>Expired Meter</option>
            <option>No Parking Zone</option>
          </select>
          <button class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg">
            Filter
          </button>
        </div>
      </div>

      <!-- Table -->
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
          <thead class="bg-gray-100 border-b">
            <tr>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Plate</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Violation</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Location</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Enforcer</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr class="border-b hover:bg-gray-50">
              <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                No clamping records yet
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
