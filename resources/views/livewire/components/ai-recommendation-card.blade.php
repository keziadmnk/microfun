{{-- AI Recommendation Card - Livewire Components Version --}}
{{-- Alias component: gunakan <x-livewire.components.ai-recommendation-card> --}}
{{-- Atau gunakan yang di resources/views/components/ai-recommendation-card.blade.php --}}

@props([
    'name',
    'organization' => '',
    'type' => 'Funder',
    'matchScore' => 0,
    'fields' => [],
    'insight' => '',
    'actionButtonText' => 'Ajukan',
    'rank' => null,
])

{{-- Delegate ke main component --}}
<x-ai-recommendation-card
    :name="$name"
    :organization="$organization"
    :type="$type"
    :matchScore="$matchScore"
    :fields="$fields"
    :insight="$insight"
    :actionButtonText="$actionButtonText"
    :rank="$rank"
/>
