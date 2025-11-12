<div>
   
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>@yield('title')</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active">@yield('title')</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <div class="card">
        <div class="card-header">
          <div class="d-flex justify-content-between">
            <button type="button" class="btn btn-sm btn-primary"> <i class="nav-icon fas fa-plus"></i> Tambah Data</button>
            <button type="button" class="btn btn-sm btn-success"> <i class="nav-icon fas fa-print"></i> Cetak</button>
          </div>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered">
              <thead>
                <tr class="text-center">
                  <th class="text-left">No.</th>
                  <th class="text-left">Nama</th>
                  <th>Email</th>
                  <th>Role</th>
                  <th class="text-center"><i class="fas fa-cog"></i></th>
                </tr>
              </thead>
              <tbody>
                @foreach ($user as $item)
                  <tr class="text-center">
                    <td class="text-left">{{ $loop->iteration }}.</td>
                    <td class="text-left">{{ $item->nama }}</td>
                    <td>{{ $item->email }}</td>
                    <td>
                      @if ($item->role=='Super Admin')
                        <span class="badge badge-info">{{ $item->role }}</span>  
                      @else
                        <span class="badge badge-success">{{ $item->role }}</span>  
                      @endif
                    </td>
                    <td>
                      <button class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></button>
                      <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
        <!-- /.card-body -->
      </div>
      <!-- /.card -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
</div>
