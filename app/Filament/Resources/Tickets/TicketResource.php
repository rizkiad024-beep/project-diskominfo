<?php

namespace App\Filament\Resources\Tickets;

use App\Filament\Resources\Tickets\Pages;
use App\Models\Ticket;
use Filament\Actions\EditAction;
use Filament\Schemas\Schema;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    // Ikon menu di dasbor
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-ticket';    
    protected static ?string $navigationLabel = 'Manajemen Tiket';

    public static function form(Schema $form): Schema 
       {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->label('Pelanggan')
                    ->required()
                    ->searchable(),

                Forms\Components\Select::make('category_id')
                    ->relationship('category', 'name')
                    ->label('Kategori / Departemen')
                    ->required()
                    ->searchable(),

                Forms\Components\TextInput::make('subject')
                    ->label('Subjek Keluhan')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi Detail')
                    ->required()
                    ->columnSpanFull(),

                Forms\Components\Select::make('status')
                    ->label('Status Tiket')
                    ->options([
                        'open' => 'Open (Terbuka)',
                        'in_progress' => 'In Progress (Diproses)',
                        'resolved' => 'Resolved (Selesai)',
                        'closed' => 'Closed (Ditutup)',
                    ])
                    ->default('open')
                    ->required(),

                Forms\Components\Select::make('priority')
                    ->label('Prioritas')
                    ->options([
                        'low' => 'Low (Rendah)',
                        'medium' => 'Medium (Sedang)',
                        'high' => 'High (Tinggi)',
                    ])
                    ->default('medium')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ticket_number')
                    ->label('No. Tiket')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Departemen')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('subject')
                    ->label('Subjek')
                    ->searchable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'open' => 'danger',
                        'in_progress' => 'warning',
                        'resolved' => 'success',
                        'closed' => 'gray',
                        default => 'primary',
                    }),

                Tables\Columns\TextColumn::make('priority')
                    ->label('Prioritas')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'low' => 'info',
                        'medium' => 'warning',
                        'high' => 'danger',
                        default => 'primary',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Anda bisa menambahkan filter khusus nanti di sini
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ;
    }

    public static function getRelations(): array
    {
        return [
            // Tempat menambahkan fitur Balas Tiket (Replies) nanti
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTickets::route('/'),
            'create' => Pages\CreateTicket::route('/create'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),
        ];
    }
}
