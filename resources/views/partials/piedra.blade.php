{{-- Dibujo de la piedra: la forma sale del id para que cada una sea distinta --}}
@php
    $n = $producto->id;
    $forma = sprintf('%d%% %d%% %d%% %d%% / %d%% %d%% %d%% %d%%',
        35 + ($n * 13) % 30, 65 - ($n * 7) % 30, 40 + ($n * 11) % 25, 60 - ($n * 5) % 25,
        45 + ($n * 3) % 20, 55 - ($n * 9) % 20, 50 + ($n * 17) % 15, 50 - ($n * 19) % 15);
@endphp
<div class="piedra {{ $tamano ?? '' }}" style="--color: {{ $producto->color }}; border-radius: {{ $forma }}; rotate: {{ ($n * 23) % 30 - 15 }}deg;">
    <span class="piedra__ojos"></span>
</div>
