
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réserver un rendez-vous - M5 Care</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-body p-4 p-md-5">

            <h1 class="text-primary mb-2">M5 Care</h1>
            <h2 class="h4 mb-4">Réserver un rendez-vous médical</h2>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('appointments.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nom complet</label>
                    <input type="text" name="patient_name"
                           class="form-control" value="{{ old('patient_name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Adresse e-mail</label>
                    <input type="email" name="patient_email"
                           class="form-control" value="{{ old('patient_email') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Téléphone</label>
                    <input type="tel" name="patient_phone"
                           class="form-control" value="{{ old('patient_phone') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Médecin</label>
                    <select name="doctor_id" class="form-select" required>
                        <option value="">Choisir un médecin</option>

                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor->id }}"
                                @selected(old('doctor_id') == $doctor->id)>
                                {{ $doctor->name }}
                            </option>
                        @endforeach
                    </select>

                    @if ($doctors->isEmpty())
                        <small class="text-danger">
                            Aucun médecin disponible pour le moment.
                        </small>
                    @endif
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="appointment_date"
                               min="{{ now()->toDateString() }}"
                               class="form-control"
                               value="{{ old('appointment_date') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Heure</label>
                        <input type="time" name="appointment_time"
                               class="form-control"
                               value="{{ old('appointment_time') }}" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Motif de consultation (facultatif)</label>
                    <textarea name="reason" class="form-control" rows="3">{{ old('reason') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Envoyer ma demande
                </button>
            </form>

        </div>
    </div>
</div>

</body>
</html>
