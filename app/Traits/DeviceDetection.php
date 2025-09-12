<?php

namespace App\Traits;

use Jenssegers\Agent\Agent;

trait DeviceDetection
{
    /**
     * Detecta si el dispositivo es móvil
     */
    protected static function getDevice(): bool
    {
        $agent = new Agent();
        $isMobile = $agent->isMobile();

        return $isMobile;
    }

    /**
     * Detecta si el dispositivo es tablet
     */
    protected static function isTablet(): bool
    {
        $agent = new Agent();
        return $agent->isTablet();
    }

    /**
     * Detecta si el dispositivo es escritorio
     */
    protected static function isDesktop(): bool
    {
        $agent = new Agent();
        return $agent->isDesktop();
    }

    /**
     * Obtiene el tipo de dispositivo
     */
    protected static function getDeviceType(): string
    {
        $agent = new Agent();
        
        if ($agent->isMobile()) {
            return 'mobile';
        } elseif ($agent->isTablet()) {
            return 'tablet';
        } else {
            return 'desktop';
        }
    }

    /**
     * Obtiene información completa del dispositivo
     */
    protected static function getDeviceInfo(): array
    {
        $agent = new Agent();
        
        return [
            'device' => $agent->device(),
            'platform' => $agent->platform(),
            'browser' => $agent->browser(),
            'version' => $agent->version($agent->browser()),
            'is_mobile' => $agent->isMobile(),
            'is_tablet' => $agent->isTablet(),
            'is_desktop' => $agent->isDesktop(),
            'is_robot' => $agent->isRobot(),
            'languages' => $agent->languages(),
        ];
    }
}
