<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\Pages\ViewUser;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Usuarios';
    protected static ?string $modelLabel = 'Usuario';
    protected static ?string $pluralModelLabel = 'Usuarios';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nombre Completo')
                ->required()
                ->maxLength(255),

            TextInput::make('email')
                ->label('Correo Electrónico')
                ->email()
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),

            TextInput::make('password')
                ->label('Contraseña')
                ->password()
                ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                ->dehydrated(fn ($state) => filled($state))
                ->required(fn (string $operation): bool => $operation === 'create'),

            Select::make('roles')
                ->label('Rol')
                ->relationship('roles', 'name')
                ->preload()
                ->required(),

            Select::make('tutor_id')
                ->label('Tutor Asignado')
                ->options(
                    User::whereHas('roles', fn ($q) => $q->where('name', 'Tutor'))
                        ->pluck('name', 'id')
                )
                ->searchable()
                ->nullable()
                ->helperText('Solo asignar para estudiantes'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')
                ->label('Nombre')
                ->searchable()
                ->sortable(),

            TextColumn::make('email')
                ->label('Correo')
                ->searchable(),

            TextColumn::make('roles.name')
                ->label('Rol')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'Administrador' => 'danger',
                    'Bibliotecario' => 'warning',
                    'Tutor' => 'info',
                    'Estudiante' => 'success',
                    default => 'gray',
                }),
            
            TextColumn::make('tutor.name')
                ->label('Tutor Asignado')
                ->placeholder('Sin tutor')
                ->searchable(),

            TextColumn::make('created_at')
                ->label('Registrado')
                ->date()
                ->sortable(),
        ])
        ->filters([
            SelectFilter::make('roles')
                ->label('Filtrar por Rol')
                ->relationship('roles', 'name'),
        ]);
    }

    public static function canAccess(): bool
    {
        return auth()->user()->hasRole('Administrador');
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasRole('Administrador');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->hasRole('Administrador');
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->hasRole('Administrador');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'view' => ViewUser::route('/{record}'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}