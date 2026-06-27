@props(['disabled' => false])

<input @disabled($disabled)
  {{ $attributes->merge([
    'class' => 'border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm'
  ]) }}>
