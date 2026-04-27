@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 bg-white text-gray-900 focus:border-brand-magenta focus:ring-brand-magenta rounded-xl shadow-sm']) }}>
