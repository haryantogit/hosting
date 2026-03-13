<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServerResource\Pages;
use App\Filament\Resources\ServerResource\RelationManagers;
use App\Models\Server;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ServerResource extends Resource
{
    protected static ?string $model = Server::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required(),
                Forms\Components\TextInput::make('panel_url')
                    ->required(),
                Forms\Components\TextInput::make('api_key')
                    ->required(),
                Forms\Components\Toggle::make('is_active')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('panel_url')
                    ->searchable(),
                Tables\Columns\TextColumn::make('api_key')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('checkConnection')
                    ->label('Check Connection')
                    ->icon('heroicon-o-check-circle')
                    ->color('info')
                    ->action(function (Server $record) {
                        $service = new \App\Services\PanelService($record);
                        $result = $service->getStatus();

                        if (is_array($result)) {
                            \Filament\Notifications\Notification::make()
                                ->title('Connected')
                                ->body('Successfully connected to aaPanel!')
                                ->success()
                                ->send();
                        } else {
                            \Filament\Notifications\Notification::make()
                                ->title('Connection Failed')
                                ->body('Could not connect to aaPanel. Please check your URL and API Key.')
                                ->danger()
                                ->send();
                        }
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('createTestSite')
                    ->label('Create Test Site')
                    ->icon('heroicon-o-globe-alt')
                    ->color('success')
                    ->form([
                        Forms\Components\TextInput::make('domain')
                            ->required()
                            ->placeholder('test.example.com'),
                    ])
                    ->action(function (Server $record, array $data) {
                        $service = new \App\Services\PanelService($record);
                        $result = $service->addSite($data['domain']);

                        if (isset($result['status']) && $result['status'] === true) {
                            \Filament\Notifications\Notification::make()
                                ->title('Success')
                                ->body('Site ' . $data['domain'] . ' created successfully!')
                                ->success()
                                ->send();
                        } else {
                            \Filament\Notifications\Notification::make()
                                ->title('Error')
                                ->body($result['msg'] ?? 'Failed to create site')
                                ->danger()
                                ->send();
                        }
                    }),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageServers::route('/'),
        ];
    }
}
