@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 hover:border-red-400 focus:border-red-600 focus:ring-red-600 rounded-xl shadow-sm py-3 px-4 text-base md:py-4 md:px-5 md:text-lg transition-all duration-300']) }}>
