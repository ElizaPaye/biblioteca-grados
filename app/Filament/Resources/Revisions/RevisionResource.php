<?php

namespace App\Filament\Resources\Revisions;

use App\Filament\Resources\Revisions\Pages\CreateRevision;
use App\Filament\Resources\Revisions\Pages\EditRevision;
use App\Filament\Resources\Revisions\Pages\ListRevisions;
use App\Filament\Resources\Revisions\Pages\ViewRevision;
use App\Models\Revision;
use App\Models\TrabajoGrado;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Actions\Action;

class RevisionResource extends Resource
{
    protected static ?string $model = Revision::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationLabel = 'Revisiones';
    protected static ?string $modelLabel = 'Revisión';
    protected static ?string $pluralModelLabel = 'Revisiones';

    public static function form(Schema $schema): Schema
    {
        $user = auth()->user();

        return $schema->components([
            Select::make('trabajo_grado_id')
                ->label('Trabajo de Grado')
                ->options(function () use ($user) {
                    if ($user->hasRole('Tutor')) {
                        // Tutor solo ve trabajos de sus estudiantes
                        return TrabajoGrado::whereIn(
                            'autor',
                            $user->estudiantes()->pluck('name')
                        )->pluck('titulo', 'id');
                    }
                    return TrabajoGrado::all()->pluck('titulo', 'id');
                })
                ->searchable()
                ->required(),

            // Tutor aparece por defecto, Admin elige
            Select::make('user_id')
                ->label('Tutor Revisor')
                ->options(
                    User::whereHas('roles', fn ($q) => $q->where('name', 'Tutor'))
                        ->pluck('name', 'id')
                )
                ->default(fn () => $user->hasRole('Tutor') ? $user->id : null)
                ->disabled(fn () => $user->hasRole('Tutor'))
                ->dehydrated()
                ->searchable()
                ->required(),

            DatePicker::make('fecha_revision')
                ->label('Fecha de Revisión')
                ->default(now())
                ->required(),

            Select::make('resultado')
                ->label('Resultado')
                ->options([
                    'En Revisión' => 'En Revisión',
                    'Aprobado' => 'Aprobado',
                    'Rechazado' => 'Rechazado',
                ])
                ->required(),

            Textarea::make('observacion')
                ->label('Observaciones')
                ->rows(4)
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        $user = auth()->user();

        return $table
            ->modifyQueryUsing(function ($query) use ($user) {
                if ($user->hasRole('Tutor')) {
                    // Tutor solo ve revisiones de sus estudiantes
                    $query->whereHas('trabajoGrado', function ($q) use ($user) {
                        $q->whereIn('autor', $user->estudiantes()->pluck('name'));
                    });
                }
            })
            ->columns([
                TextColumn::make('trabajoGrado.titulo')
                    ->label('Trabajo de Grado')
                    ->searchable()
                    ->limit(40),

                TextColumn::make('trabajoGrado.autor')
                    ->label('Estudiante')
                    ->searchable(),

                TextColumn::make('tutor.name')
                    ->label('Tutor')
                    ->searchable(),

                TextColumn::make('fecha_revision')
                    ->label('Fecha')
                    ->date(),

                TextColumn::make('resultado')
                    ->label('Resultado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Aprobado' => 'success',
                        'Rechazado' => 'danger',
                        'En Revisión' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('observacion')
                    ->label('Observaciones')
                    ->limit(50)
                    ->placeholder('Sin observaciones'),
            ])
            ->filters([
                SelectFilter::make('resultado')
                    ->label('Resultado')
                    ->options([
                        'En Revisión' => 'En Revisión',
                        'Aprobado' => 'Aprobado',
                        'Rechazado' => 'Rechazado',
                    ]),

            ]) 
            ->headerActions([
                Action::make('pdf')
                    ->label('Reporte PDF')
                    ->icon('heroicon-o-document')
                    ->color('danger')
                    ->visible(fn() =>
                        auth()->user()->hasRole('Administrador')
                        ||
                        auth()->user()->hasRole('Bibliotecario')
                    )
                    ->url(fn() =>
                        route(
                            'revisiones.pdf',
                            request('estudiante_id')
                        )
                    ),

                Action::make('excel')
                    ->label('Reporte Excel')
                    ->icon('heroicon-o-table-cells')
                    ->color('success')
                    ->visible(fn() =>
                        auth()->user()->hasRole('Administrador')
                        ||
                        auth()->user()->hasRole('Bibliotecario')
                    )
                    ->url(fn() =>
                        route(
                            'revisiones.excel',
                            request('estudiante_id')
                        )
                    ),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRevisions::route('/'),
            'create' => CreateRevision::route('/create'),
            'view' => ViewRevision::route('/{record}'),
            'edit' => EditRevision::route('/{record}/edit'),
        ];
    }

    public static function canAccess(): bool
    {
        return auth()->user()->hasRole(['Administrador', 'Tutor']);
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasRole(['Administrador', 'Tutor']);
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->hasRole(['Administrador', 'Tutor']);
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->hasRole('Administrador');
    }
}