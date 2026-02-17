<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class SuperAdminSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-adjustments';
    protected static ?string $navigationLabel = 'Super Admin Controls';
    protected static ?string $navigationGroup = 'System Administration';
    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.super-admin-settings';
    
    // Only show to super_admin
    protected static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->role === 'super_admin';
    }

    public function mount(): void
    {
        abort_unless(auth()->user()->role === 'super_admin', 403);
        
        $settings = SiteSetting::firstOrCreate();
        
        $this->form->fill([
            'enable_plans' => $settings->enable_plans,
            'payment_lock_status' => $settings->payment_lock_status,
            'payment_lock_message' => $settings->payment_lock_message,
            'upi_id' => $settings->upi_id,
            'payment_qr_code' => $settings->payment_qr_code,
            'enable_ads' => $settings->enable_ads,
            'enable_news' => $settings->enable_news,
            'enable_news' => $settings->enable_news,
            'enable_static_pages' => $settings->enable_static_pages,
            'enable_public_login' => $settings->enable_public_login,
            'enable_public_subscription' => $settings->enable_public_subscription,
        ]);
    }

    protected function getFormSchema(): array
    {
        return [
            Section::make('Global Feature Toggles')
                ->description('Control visibility of major features across the platform.')
                ->schema([
                    Toggle::make('enable_plans')
                        ->label('Enable Plans & Subscriptions')
                        ->helperText('If disabled, the Plans page will be hidden from the frontend.')
                        ->onColor('success')
                        ->offColor('danger'),
                    Toggle::make('enable_ads')
                        ->label('Enable Ads System')
                        ->onColor('success')
                        ->offColor('danger'),
                    Toggle::make('enable_news')
                        ->label('Enable Breaking News Ticker')
                        ->onColor('success')
                        ->offColor('danger'),
                    Toggle::make('enable_static_pages')
                        ->label('Enable Static Pages')
                        ->onColor('success')
                        ->offColor('danger'),
                    Toggle::make('enable_public_login')
                        ->label('Public Login System')
                        ->helperText('Allow visitors to log in. If disabled, Login button is hidden.')
                        ->onColor('success')
                        ->offColor('danger'),
                    Toggle::make('enable_public_subscription')
                        ->label('Public Subscriptions')
                        ->helperText('Allow visitors to subscribe. If disabled, Subscribe button is hidden and plans are restricted to Admin.')
                        ->onColor('success')
                        ->offColor('danger'),
                ]),

            Section::make('Security & Payment Lock')
                ->description('Lock the dashboard for admins until payment is made.')
                ->schema([
                    Toggle::make('payment_lock_status')
                        ->label('Lock Admin Dashboard')
                        ->helperText('If enabled, regular admins will see a payment required screen.')
                        ->onColor('danger')
                        ->offColor('success'),

                    Textarea::make('payment_lock_message')
                        ->label('Lock Screen Message')
                        ->rows(3)
                        ->default('Your subscription has ended. Please pay to continue using the platform.'),
                    
                    TextInput::make('upi_id')
                        ->label('UPI ID')
                        ->placeholder('example@upi'),
                    
                    FileUpload::make('payment_qr_code')
                        ->label('Payment QR Code')
                        ->image()
                        ->directory('payment-qr'),
                ]),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();
        
        $settings = SiteSetting::firstOrCreate();
        $settings->update($data);

        Notification::make() 
            ->title('Settings Saved')
            ->success()
            ->send();
    }
}
