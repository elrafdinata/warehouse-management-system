<?php
if (!function_exists('canSeeValues')) {
    function canSeeValues(): bool {
        return \App\Helpers\WmsHelper::canSeeValues();
    }
}
if (!function_exists('rp')) {
    function rp(?float $value): string {
        return \App\Helpers\WmsHelper::rp($value);
    }
}
