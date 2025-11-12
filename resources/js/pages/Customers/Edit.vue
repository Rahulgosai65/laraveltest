<template>
  <AppLayout>
    <div class="p-6">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Edit Customer</h1>
        <Link :href="index().url" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
          Back
        </Link>
      </div>

      <div class="bg-white shadow rounded-lg p-6">
        <form @submit.prevent="submit">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Customer Code -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Customer Code *</label>
              <input v-model="form.customer_code" type="text" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
              <div v-if="form.errors.customer_code" class="text-red-500 text-sm mt-1">{{ form.errors.customer_code }}</div>
            </div>

            <!-- Customer -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Customer *</label>
              <input v-model="form.customer" type="text" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
              <div v-if="form.errors.customer" class="text-red-500 text-sm mt-1">{{ form.errors.customer }}</div>
            </div>

            <!-- Address -->
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
              <textarea v-model="form.address" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <!-- City -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">City *</label>
              <select v-model="form.city_id" required @change="onCityChange" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Select City</option>
                <option v-for="city in cities" :key="city.id" :value="city.id">{{ city.city }}</option>
              </select>
              <div v-if="form.errors.city_id" class="text-red-500 text-sm mt-1">{{ form.errors.city_id }}</div>
            </div>

            <!-- Pin Code -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Pin Code</label>
              <input v-model="form.pin_code" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
            </div>

            <!-- State (Disabled) -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">State</label>
              <input :value="selectedCity?.state?.state || ''" disabled class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100" />
            </div>

            <!-- State Code (Disabled) -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">State Code</label>
              <input :value="selectedCity?.state?.state_code || ''" disabled class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100" />
            </div>

            <!-- Country (Disabled) -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Country</label>
              <input :value="selectedCity?.state?.country?.country || ''" disabled class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100" />
            </div>

            <!-- Phone No -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Phone No.</label>
              <input v-model="form.phone_no" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
            </div>

            <!-- Email ID -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Email ID</label>
              <input v-model="form.email_id" type="email" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
              <div v-if="form.errors.email_id" class="text-red-500 text-sm mt-1">{{ form.errors.email_id }}</div>
            </div>

            <!-- Web Address -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Web Address</label>
              <input v-model="form.web_address" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
            </div>

            <!-- GSTIN -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">GSTIN</label>
              <input v-model="form.gstin" type="text" maxlength="15" :disabled="!isIndiaSelected" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-100" />
              <div v-if="form.errors.gstin" class="text-red-500 text-sm mt-1">{{ form.errors.gstin }}</div>
            </div>

            <!-- PAN -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">PAN</label>
              <input v-model="form.pan" type="text" maxlength="10" :disabled="!isIndiaSelected" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-100" />
              <div v-if="form.errors.pan" class="text-red-500 text-sm mt-1">{{ form.errors.pan }}</div>
            </div>

            <!-- Payment Terms -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Payment Terms</label>
              <input v-model="form.payment_terms" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
            </div>

            <!-- Contact Person -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Contact Person *</label>
              <input v-model="form.contact_person" type="text" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
              <div v-if="form.errors.contact_person" class="text-red-500 text-sm mt-1">{{ form.errors.contact_person }}</div>
            </div>

            <!-- Designation -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Designation</label>
              <input v-model="form.designation" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
            </div>

            <!-- Contact Phone No -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Phone No.</label>
              <input v-model="form.contact_phone_no" type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
            </div>

            <!-- Mobile No -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Mobile No. {{ form.sms_option ? '*' : '' }}</label>
              <input v-model="form.mobile_no" type="text" :required="!!form.sms_option" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
              <div v-if="form.errors.mobile_no" class="text-red-500 text-sm mt-1">{{ form.errors.mobile_no }}</div>
            </div>

            <!-- Contact Email ID -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Email ID {{ form.email_option ? '*' : '' }}</label>
              <input v-model="form.contact_email_id" type="email" :required="!!form.email_option" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
              <div v-if="form.errors.contact_email_id" class="text-red-500 text-sm mt-1">{{ form.errors.contact_email_id }}</div>
            </div>

            <!-- SMS Options -->
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-2">Send SMS For</label>
              <div class="flex gap-4">
                <label class="flex items-center">
                  <input v-model="form.sms_option" value="report" type="radio" name="sms" class="mr-2" />
                  Report
                </label>
                <label class="flex items-center">
                  <input v-model="form.sms_option" value="invoice" type="radio" name="sms" class="mr-2" />
                  Invoice
                </label>
                <label class="flex items-center">
                  <input v-model="form.sms_option" value="" type="radio" name="sms" class="mr-2" />
                  None
                </label>
              </div>
            </div>

            <!-- Email Options -->
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-2">Send Email For</label>
              <div class="flex gap-4">
                <label class="flex items-center">
                  <input v-model="form.email_option" value="report" type="radio" name="email" class="mr-2" />
                  Report
                </label>
                <label class="flex items-center">
                  <input v-model="form.email_option" value="invoice" type="radio" name="email" class="mr-2" />
                  Invoice
                </label>
                <label class="flex items-center">
                  <input v-model="form.email_option" value="" type="radio" name="email" class="mr-2" />
                  None
                </label>
              </div>
            </div>
          </div>

          <div class="flex gap-4 mt-6">
            <button type="submit" :disabled="form.processing" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 disabled:opacity-50">
              {{ form.processing ? 'Updating...' : 'Update Customer' }}
            </button>
            <Link :href="index().url" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">Cancel</Link>
          </div>
        </form>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3'
import { computed } from 'vue'
import AppLayout from '@/layouts/AppLayout.vue'
import { index, update } from '@/routes/customers'

const props = defineProps({
  customer: Object,
  cities: Array
})

const form = useForm({
  customer_code: props.customer.customer_code,
  customer: props.customer.customer,
  address: props.customer.address || '',
  city_id: props.customer.city_id,
  pin_code: props.customer.pin_code || '',
  phone_no: props.customer.phone_no || '',
  email_id: props.customer.email_id || '',
  web_address: props.customer.web_address || '',
  gstin: props.customer.gstin || '',
  pan: props.customer.pan || '',
  payment_terms: props.customer.payment_terms || '',
  contact_person: props.customer.contact_person,
  designation: props.customer.designation || '',
  contact_phone_no: props.customer.contact_phone_no || '',
  mobile_no: props.customer.mobile_no || '',
  contact_email_id: props.customer.contact_email_id || '',
  sms_option: props.customer.sms_report ? 'report' : props.customer.sms_invoice ? 'invoice' : '',
  email_option: props.customer.email_report ? 'report' : props.customer.email_invoice ? 'invoice' : ''
})

const selectedCity = computed(() => {
  return props.cities.find(c => c.id == form.city_id)
})

const isIndiaSelected = computed(() => {
  return selectedCity.value?.state?.country?.country === 'India'
})

const onCityChange = () => {
  if (!isIndiaSelected.value) {
    form.gstin = ''
    form.pan = ''
  }
}

const submit = () => {
  form.put(update(props.customer.id).url)
}
</script>