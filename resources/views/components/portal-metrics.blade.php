@props(['metrics'])
<div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
  @foreach($metrics as [$icon, $label, $value, $tone])
    <article class="portal-card flex flex-col gap-3 p-4 shadow-theme-xs sm:flex-row sm:items-center sm:gap-3 2xl:gap-4 2xl:p-5">
      <div @class(['grid size-11 shrink-0 place-items-center rounded-xl 2xl:size-14',
        'bg-brand-50 text-brand-500 dark:bg-brand-500/15' => $tone === 'blue',
        'bg-warning-50 text-warning-600 dark:bg-warning-500/15' => $tone === 'amber',
        'bg-success-50 text-success-600 dark:bg-success-500/15' => $tone === 'green',
        'bg-violet-50 text-violet-600 dark:bg-violet-500/15 dark:text-violet-400' => $tone === 'violet'])>
        <x-portal-icon :name="$icon" class="size-6 sm:size-7"/>
      </div>
      <div>
        <p class="text-2xl font-semibold tabular-nums dark:text-white">{{ number_format($value, 0, ',', '.') }}</p>
        <h2 class="text-sm text-gray-500 dark:text-gray-400">{{ $label }}</h2>
      </div>
    </article>
  @endforeach
</div>
