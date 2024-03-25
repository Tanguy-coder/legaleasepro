@extends('layouts.base')

@section('title')
Liste des utilisateurs
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="bgc-white bd bdrs-3 p-20 mB-20">
                <h4 class="c-grey-900 mB-20">Liste des utilisateurs</h4>
                <table id="example" class="table table-striped" style="width:100%">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Nom & Prénoms</th>
                            <th scope="col">Pseudo</th>
                            <th scope="col">Role</th>
                            <th scope="col">Téléphone</th>
                            <th scope="col">email</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->pseudo }}</td>
                            <td>{{ $user->contact }}</td>
                            <td>{{ $user->groupe->libelle }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <a href="{{ route('users.show',$user->id) }}" class="btn btn-light btn-sm me-1" data-bs-toggle="tooltip"
                                    data-bs-placement="bottom" data-bs-title="Voire"><i class="link-icon fa fa-eye-slash text-success"></i></a>
                                <a href="{{ route('users.edit',$user->id) }}" class="btn btn-light btn-sm me-1" data-bs-toggle="tooltip"
                                    data-bs-placement="bottom" data-bs-title="Editer"><i class="link-icon fa fa-pencil text-primary"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
