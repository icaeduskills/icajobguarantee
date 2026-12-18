{{ $settings['foundation_year'] }} {{ (int) date('Y') }}
{{ $age = (int) date('Y') - (isset($settings['foundation_year']) ? (int) $settings['foundation_year'] : 26) }}
