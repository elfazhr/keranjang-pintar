<?php
$files = ['resources/views/dashboard.blade.php', 'resources/views/analytics.blade.php'];

foreach ($files as $file) {
    if (!file_exists($file)) continue;
    $c = file_get_contents($file);

    // Fix duplicated / conflicting text colors in buttons
    $c = str_replace('text-rose-600 text-slate-800', 'text-rose-600', $c);
    $c = str_replace('text-white text-slate-800', 'text-white', $c);
    $c = str_replace('text-slate-800 drop-shadow-sm', 'text-white drop-shadow-sm', $c);
    
    // Fix Dashboard Nav button
    $c = str_replace('hover:bg-indigo-100 hover:bg-indigo-200 text-indigo-700', 'hover:bg-indigo-50 text-indigo-700', $c);
    $c = str_replace('text-slate-700 font-bold border border-transparent hover:bg-indigo-50 text-indigo-700', 'text-indigo-600 hover:text-indigo-700 hover:bg-indigo-50', $c);

    // Fix Setup Sheets button (Still has E50914)
    $c = str_replace('bg-[#E50914] text-slate-800', 'bg-gradient-to-r from-pink-500 to-rose-500 text-white', $c);
    
    // Fix Gallery Button duplicates
    $c = preg_replace('/bg-white text-slate-700 font-bold border border-transparent hover:bg-indigo-[0-9]+ hover:bg-indigo-[0-9]+ text-indigo-[0-9]+/', 'bg-white text-indigo-600 hover:text-indigo-700 hover:bg-indigo-50', $c);
    $c = preg_replace('/bg-white text-slate-700 border border-transparent hover:bg-indigo-[0-9]+ hover:bg-indigo-[0-9]+ text-indigo-[0-9]+/', 'bg-white text-indigo-600 hover:bg-indigo-50 hover:text-indigo-700 border-indigo-100', $c);
    
    // Fix Camera Button
    $c = str_replace('bg-gradient-to-r from-sky-500 to-blue-600 text-slate-800', 'bg-gradient-to-r from-sky-500 to-blue-600 text-white', $c);

    // Fix Submit Button (Massive mess)
    $c = preg_replace('/bg-rose-100 hover:bg-rose-200 text-rose-600 disabled:bg-indigo-[0-9]+ hover:bg-indigo-[0-9]+ text-indigo-[0-9]+ disabled:text-\[\#666\] disabled:shadow-none text-slate-800 font-black/', 'bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-black disabled:from-slate-200 disabled:to-slate-300 disabled:text-slate-400 disabled:shadow-none', $c);
    
    // Fix Send to Sheets button
    $c = preg_replace('/bg-rose-100 hover:bg-rose-200 text-rose-600 disabled:bg-indigo-[0-9]+ hover:bg-indigo-[0-9]+ text-indigo-[0-9]+ disabled:text-\[\#666\] disabled:shadow-none text-white font-black/', 'bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 text-white font-black disabled:from-slate-200 disabled:to-slate-300 disabled:text-slate-400 disabled:shadow-none', $c);

    // Ensure chart shimmer is fixed
    $c = str_replace('bg-[#E50914] rounded-full shimmer-bg', 'bg-indigo-500 rounded-full shimmer-bg', $c);
    
    // Fix leftover target sheet URL info box E50914
    $c = str_replace('bg-[#E50914]/20 border border-[#E50914]', 'bg-indigo-50 border border-indigo-200', $c);

    file_put_contents($file, $c);
}
echo "Done\n";
