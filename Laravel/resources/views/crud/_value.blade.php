{{-- Дати форматуємо, пов'язані моделі виводяться через __toString() --}}
@php($value = $item->{$column})
@if ($value instanceof \DateTimeInterface)
{{ $value->format($value->format('H:i') === '00:00' ? 'Y-m-d' : 'Y-m-d H:i') }}
@else
{{ $value }}
@endif
