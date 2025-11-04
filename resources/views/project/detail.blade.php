<h2>Detail Project: {{ $project->nama_project }}</h2>

<form method="POST" action="/admin/projects/{{ $project->id }}/assign">
    @csrf
    <h3>Pilih Karyawan:</h3>

    @foreach($karyawans as $k)
        <label>
            <input type="checkbox" name="karyawan_ids[]" value="{{ $k->id }}"
                {{ $project->karyawans->contains($k->id) ? 'checked' : '' }}>
            {{ $k->nama }}
        </label><br>
    @endforeach

    <button type="submit">Update Tim Project</button>
</form>
