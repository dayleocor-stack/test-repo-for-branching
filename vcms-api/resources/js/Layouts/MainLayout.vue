<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center">
            <h1 class="text-2xl font-bold text-blue-600">VCMS</h1>
            <span class="ml-2 text-gray-600">Dashboard</span>
          </div>
          
          <ul class="flex space-x-6">
            <li>
              <Link href="/dashboard" class="text-gray-700 hover:text-blue-600 font-medium">
                Dashboard
              </Link>
            </li>
            <li>
              <Link href="/clampings" class="text-gray-700 hover:text-blue-600 font-medium">
                Clampings
              </Link>
            </li>
            <li>
              <Link href="/payments" class="text-gray-700 hover:text-blue-600 font-medium">
                Payments
              </Link>
            </li>
            <li v-if="canManageUsers">
              <Link href="/users" class="text-gray-700 hover:text-blue-600 font-medium">
                Users
              </Link>
            </li>
            <li>
              <Link href="/analytics" class="text-gray-700 hover:text-blue-600 font-medium">
                Analytics
              </Link>
            </li>
          </ul>

          <div class="flex items-center space-x-4">
            <span class="text-gray-700">{{ userEmail }}</span>
            <form @submit.prevent="logout">
              <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                Logout
              </button>
            </form>
          </div>
        </div>
      </div>
    </nav>

    <!-- Content -->
    <div class="max-w-7xl mx-auto py-8 px-4">
      <slot />
    </div>
  </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3'
import { computed } from 'vue'

defineProps({
  auth: Object,
})

const form = useForm({})

const userEmail = computed(() => {
  return 'Admin User'
})

const canManageUsers = computed(() => {
  return true // Check role from auth
})

const logout = () => {
  form.post('/logout')
}
</script>

<style scoped>
</style>
