<?php

namespace App\Filament\Resources\TrabajoGrados;

use App\Filament\Resources\TrabajoGrados\Pages\CreateTrabajoGrado;
use App\Filament\Resources\TrabajoGrados\Pages\EditTrabajoGrado;
use App\Filament\Resources\TrabajoGrados\Pages\ListTrabajoGrados;
use App\Filament\Resources\TrabajoGrados\Pages\ViewTrabajoGrado;
use App\Filament\Resources\TrabajoGrados\Schemas\TrabajoGradoForm;
use App\Filament\Resources\TrabajoGrados\Schemas\TrabajoGradoInfolist;
use App\Filament\Resources\TrabajoGrados\Tables\TrabajoGradosTable;
use App\Models\TrabajoGrado;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;


class TrabajoGradoResource extends Resource
{
    protected static ?string $model = TrabajoGrado::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static ?string $recordTitleAttribute = 'titulo';
    protected static ?string $navigationLabel = 'Trabajos de Grado';
    protected static ?string $modelLabel = 'Trabajo de Grado';
    protected static ?string $pluralModelLabel = 'Trabajos de Grado';

    public static function form(Schema $schema): Schema
    {
        return TrabajoGradoForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TrabajoGradoInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TrabajoGradosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();
        return $user->hasRole(['Administrador', 'Bibliotecario', 'Estudiante','Tutor']);
    }

    public static function canCreate(): bool
    {
        $user = auth()->user();
        if ($user->hasRole('Estudiante')) {
            return TrabajoGrado::where('autor', $user->name)->count() === 0;
        }
        if ($user->hasRole('Tutor')) {
            return false; // Tutor no puede crear trabajos
        }
        return $user->hasRole(['Administrador', 'Bibliotecario']);
    }

    public static function canEdit($record): bool
    {
        $user = auth()->user();

        if ($user->hasRole('Administrador')) {
            return true;
        }

        if ($user->hasRole('Bibliotecario')) {
            return true;
        }

        if ($user->hasRole('Estudiante')) {
            $estados_bloqueados = [
                'En Revisión',
                'Aprobado por Tutor',
                'Aprobado por Biblioteca',
                'Archivado'
            ];
            return !in_array($record->estado, $estados_bloqueados);
        }

        return false;
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->hasRole('Administrador');
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user->hasRole('Estudiante')) {
            $query->where('autor', $user->name);
        }

        if ($user->hasRole('Tutor')) {
            // Tutor solo ve trabajos de sus estudiantes
            $query->whereIn('autor', $user->estudiantes()->pluck('name'));
        }

        return $query;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTrabajoGrados::route('/'),
            'create' => CreateTrabajoGrado::route('/create'),
            'view' => ViewTrabajoGrado::route('/{record}'),
            'edit' => EditTrabajoGrado::route('/{record}/edit'),
        ];
    }
}