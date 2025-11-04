<h2>Daftar Project</h2>

<form method="POST" action="/admin/projects">
    @csrf
    <input type="text" name="nama_project" placeholder="Nama Project">
    <button type="submit">Buat Project</button>
</form>

<hr>

@foreach($projects as $project)
    <p>
        <strong>{{ $project->nama_project }}</strong>  
        <br>Status: {{ $project->status }}
        <br>
        <a href="/admin/projects/{{ $project->id }}">Detail</a>
    </p>
    <hr>
@endforeach
