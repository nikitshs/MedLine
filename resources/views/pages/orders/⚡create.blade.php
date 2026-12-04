<?php

use App\Models\Doctor;
use App\Models\Order;
use App\Models\Status;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Запись к врачу')] class extends Component {
    public string $specialization = '';
    public string $doctor = '';
    public string $date = '';
    public string $time = '';
    public string $reason = '';
    public string $payment = '';

    public function updatedSpecialization(): void
    {
        $this->doctor = '';
    }

    public function with(): array
    {
        return [
            'doctors' => $this->specialization !== ''
                ? Doctor::where('specialization', $this->specialization)->orderBy('name')->pluck('name')->all()
                : [],
        ];
    }

    protected function rules(): array
    {
        $doctors = Doctor::where('specialization', $this->specialization)->pluck('name')->all();

        return [
            'specialization' => ['required', Rule::in(Order::SPECIALIZATIONS)],
            'doctor' => ['required', Rule::in($doctors)],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => [
                'required',
                'date_format:H:i',
                Rule::in(Order::WORKING_HOURS),
                Rule::unique('orders', 'time')->where(
                    fn ($query) => $query
                        ->where('doctor', $this->doctor)
                        ->whereDate('date', $this->date)
                ),
            ],
            'reason' => ['required', 'string', 'max:1000'],
            'payment' => ['required', Rule::in(Order::PAYMENTS)],
        ];
    }

    public function save(): void
    {
        $data = $this->validate();
        $data['status_id'] = Status::where('title', Status::NEW)->value('id');

        try {
            auth()->user()->orders()->create($data);
        } catch (UniqueConstraintViolationException) {
            $this->addError('time', 'У выбранного врача это время уже занято.');

            return;
        }

        session()->flash('success', 'Вы записаны на приём. Статус записи — «новая».');
        $this->redirectRoute('orders.index', navigate: true);
    }
}; ?>

<section class="mx-auto w-full max-w-2xl">
    <flux:heading size="xl" level="1">Запись к врачу</flux:heading>
    <flux:subheading class="mb-6">Заполните форму — менеджер клиники подтвердит запись.</flux:subheading>

    <form wire:submit="save" class="grid gap-6 sm:grid-cols-2">
        <flux:select wire:model.live="specialization" label="Специализация" required>
            <flux:select.option value="">Выберите специализацию</flux:select.option>
            @foreach (\App\Models\Order::SPECIALIZATIONS as $item)
                <flux:select.option :value="$item">{{ $item }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model="doctor" wire:key="doctor-select-{{ $specialization }}" label="Врач" required :disabled="$specialization === ''">
            <flux:select.option value="">{{ $specialization === '' ? 'Сначала выберите специализацию' : 'Выберите врача' }}</flux:select.option>
            @foreach ($doctors as $item)
                <flux:select.option :value="$item">{{ $item }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:input wire:model="date" type="date" label="Дата приёма" :min="now()->toDateString()" required />
        <flux:input wire:model="time" type="time" label="Время приёма" min="09:00" max="18:00" step="1800" description="Часы работы клиники: с 09:00 до 18:00 с шагом 30 минут" required />

        <flux:textarea wire:model="reason" label="Причина обращения" rows="3" class="sm:col-span-2" required placeholder="Кратко опишите жалобы" />

        <flux:radio.group wire:model="payment" label="Способ оплаты" class="sm:col-span-2">
            @foreach (\App\Models\Order::PAYMENTS as $item)
                <flux:radio :value="$item" :label="$item" />
            @endforeach
        </flux:radio.group>

        <div class="flex flex-col-reverse gap-3 sm:col-span-2 sm:flex-row sm:justify-end">
            <flux:button :href="route('orders.index')" wire:navigate>Отмена</flux:button>
            <flux:button type="submit" variant="primary">Записаться</flux:button>
        </div>
    </form>
</section>
