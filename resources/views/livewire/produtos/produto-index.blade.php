<div class="mt-5">
    @if(session()->has('success'))
    <div class="alert alert-success alert-dismissible fade-show" role="alert">
        {{session('success')}}
        <button type="button" class="btn-close" data-bs-dismiss='alert' aria-label='close'></button>
    </div>

    @endif
    
        <div class="card">
            <div class="card-body">
                <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>CPF</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($usuarios as $u)
                    <tr>
                        <td>{{$u->id}}</td>
                        <td>{{$u->nome}}</td>
                        <td>{{$u->email}}</td>
                        <td>{{$u->cpf}}</td>
                        <td>
                        <a href="{{route('usuario.edit', ['id'=> $u->id])}}"
                            class="btn btn-primary btn-sm">Editar</a>

                            <button class="btn btn-danger btn-sm"
                            wire:click='delete({{$u->id}})' wire:confirm='Deseja Excluir?'>Excluir</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        </div>
</div>
