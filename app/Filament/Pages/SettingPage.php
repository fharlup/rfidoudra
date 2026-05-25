<?php
namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\TimePicker;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;

class SettingPage extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected static ?string $navigationLabel = 'Pengaturan Jam';
    protected static ?string $title           = 'Pengaturan Jam Absensi';
    protected static ?string $slug            = 'pengaturan';
    protected static ?int    $navigationSort  = 99;

    public function getView(): string
    {
        return 'filament.pages.setting-page';
    }

    public ?array $data = [];

    public static function getNavigationGroup(): ?string
    {
        return 'Master Data';
    }

    public function mount(): void
    {
        $this->form->fill([
            'jam_masuk_mulai' => Setting::get('jam_masuk_mulai', '07:00'),
            'jam_masuk_batas' => Setting::get('jam_masuk_batas', '08:00'),
            'jam_pulang'      => Setting::get('jam_pulang',      '17:00'),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TimePicker::make('jam_masuk_mulai')
                    ->label('Jam Mulai Absen Masuk')
                    ->seconds(false)
                    ->required(),

                TimePicker::make('jam_masuk_batas')
                    ->label('Batas Jam Tepat Waktu')
                    ->seconds(false)
                    ->required()
                    ->helperText('Pegawai yang tap setelah jam ini dianggap TERLAMBAT'),

                TimePicker::make('jam_pulang')
                    ->label('Jam Pulang Normal')
                    ->seconds(false)
                    ->required(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        Notification::make()
            ->title('Pengaturan berhasil disimpan!')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Pengaturan')
                ->submit('save'),
        ];
    }
}