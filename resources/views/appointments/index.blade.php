@extends('layouts.app')

@section('title', 'Randevularım')

@section('content')
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h1 class="h5 mb-3">Yeni Randevu Al</h1>

                    <form method="POST" action="{{ route('appointments.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="service_name" class="form-label">İşlem</label>
                            <select id="service_name"
                                    name="service_name"
                                    class="form-select @error('service_name') is-invalid @enderror"
                                    required>
                                <option value="">-- İşlem Seçiniz --</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service }}" @selected(old('service_name') === $service)>
                                        {{ $service }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="appointment_date" class="form-label">Tarih</label>
                            <input type="date"
                                   id="appointment_date"
                                   name="appointment_date"
                                   value="{{ old('appointment_date', date('Y-m-d')) }}"
                                   class="form-control @error('appointment_date') is-invalid @enderror"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="time_slot" class="form-label">Saat</label>
                            <select id="time_slot"
                                    name="time_slot"
                                    class="form-select @error('time_slot') is-invalid @enderror"
                                    required>
                                <option value="">-- Saat Seçiniz --</option>
                                @foreach ($timeSlots as $slot)
                                    <option value="{{ $slot }}" @selected(old('time_slot') === $slot)>
                                        {{ $slot }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="note" class="form-label">Not <span class="text-muted">(isteğe bağlı)</span></label>
                            <input type="text"
                                   id="note"
                                   name="note"
                                   value="{{ old('note') }}"
                                   class="form-control @error('note') is-invalid @enderror"
                                   placeholder="Örn: Yanlar kısa, üstler doğal">
                        </div>

                        <button type="submit" class="btn btn-dark w-100">Randevu Oluştur</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Randevularım</h2>

                    @forelse ($appointments as $appointment)
                        <div class="border rounded p-3 mb-3 d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <div class="fw-semibold">{{ $appointment->service_name }}</div>
                                <div class="text-muted small">
                                    {{ $appointment->appointment_date }} — {{ $appointment->time_slot }}
                                </div>
                                @if ($appointment->note)
                                    <div class="small mt-1">Not: {{ $appointment->note }}</div>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('appointments.destroy', $appointment) }}" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">İptal Et</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Henüz randevunuz bulunmuyor.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
