<?php

namespace RalphJSmit\Filament\RecordFinder\Forms\Components\RecordFinder;

use Closure;
use Filament\Facades\Filament;
use Filament\Resources\Resource;

trait HasModelLabel
{
    protected null | string | Closure $modelLabel = null;

    protected null | string | Closure $pluralModelLabel = null;

    public function modelLabel(string | Closure | null $label = null): static
    {
        $this->modelLabel = $label;

        return $this;
    }

    public function pluralModelLabel(string | Closure | null $label = null): static
    {
        $this->pluralModelLabel = $label;

        return $this;
    }

    public function getModelLabel(): string
    {
        if ($modelLabel = $this->evaluate($this->modelLabel)) {
            return $modelLabel;
        }

        if (
            ($panel = Filament::getCurrentPanel())
            /** @var class-string<resource> $modelResource */
            && ($modelResource = $panel->getModelResource($this->getTableQuery()->getModel()))
        ) {
            return $modelResource::getModelLabel();
        }

        return (string) str($this->getName())->remove('_id')->kebab()->replace('_', ' ')->replace('-', ' ');
    }

    public function getPluralModelLabel(): string
    {
        if ($pluralModelLabel = $this->evaluate($this->pluralModelLabel)) {
            return $pluralModelLabel;
        }

        if (
            ($panel = Filament::getCurrentPanel())
            /** @var class-string<resource> $modelResource */
            && ($modelResource = $panel->getModelResource($this->getTableQuery()->getModel()))
        ) {
            return $modelResource::getPluralModelLabel();
        }

        return (string) str($this->getModelLabel())->plural();
    }
}
