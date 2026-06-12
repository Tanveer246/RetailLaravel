@extends("layouts.master")
@section("page")

<div class="card mb-3">
    <div class="bg-holder d-none d-lg-block bg-card" style="background-image:url(../../../assets/img/icons/spot-illustrations/corner-4.png);">
    </div>
    <div class="card-body position-relative">
        <div class="row">
            <div class="col-lg-8">
                <h3>Purchase Returns</h3>                
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="row flex-between-center">
            <div class="col-4 col-sm-auto d-flex align-items-center pe-0">
                <h5 class="fs-0 mb-0 text-nowrap py-2 py-xl-0">Return List</h5>
            </div>
            <div class="col-8 col-sm-auto ms-auto text-end ps-0">                  
                <div id="return-actions">
                    <a href="{{url('purchasereturns/create')}}" class="btn btn-falcon-default btn-sm" type="button">
                        <span class="fas fa-plus" data-fa-transform="shrink-3 down-2"></span>
                        <span class="d-none d-sm-inline-block ms-1">New Return</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-bordered table-striped mb-0">
                <thead class="bg-200 text-900">
                    <tr>
                        <th>ID</th>
                        <th>Return Date</th>
                        <th>Supplier</th>   
                        
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($returns as $return)
                <tr>
                    <td class="align-middle">{{$return->id}}</td>
                    <td class="align-middle">{{date("d-m-Y", strtotime($return->return_date))}}</td>
                    <td class="align-middle"><strong>{{$return->supplier}}</strong></td>
                   
                    <td class="align-middle text-center">
                        <div class="btn-group">
                            <a class="btn btn-falcon-default btn-sm text-primary" href="{{url('purchasereturns/'.$return->id)}}" title="View">
                                <span class="fas fa-eye"></span>
                            </a>
                            <!-- <a class="btn btn-falcon-default btn-sm text-danger" 
                               href="{{url('purchasereturns/'.$return->id.'/delete')}}" 
                               onclick="return confirm('Are you sure you want to delete this Return record? This will not automatically reverse stock.')" title="Delete">
                                <span class="fas fa-trash-alt"></span>
                            </a> -->

                            
                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-light py-2">
        <div class="row flex-between-center">
            <div class="col-auto">
                <p class="fs--1 mb-0">Showing {{count($returns)}} records</p>
            </div>
        </div>
    </div>
</div>

@endsection