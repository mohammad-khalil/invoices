@extends('layouts.master')
@section('css')
<link href="{{URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('assets/plugins/datatable/css/jquery.dataTables.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/datatable/css/responsive.dataTables.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/select2/css/select2.min.css')}}" rel="stylesheet">

@endsection

@section('title')
 المنتجات
@endsection

@section('page-header')

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">المنتجات</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ قائمة المنتجات</span>
						</div>
					</div>
			
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')

 <!-- row -->
 <div class="row">
	<div class="col-xl-12">
		<div class="card mg-b-20">
			<div class="card-header">
									
				<div class="col-sm-6 col-md-4 col-xl-3 mg-t-20 mg-md-t-0">
					<a class="modal-effect btn btn-outline-primary btn-block font-weight-bold" data-effect="effect-slide-in-bottom" data-toggle="modal" href="#exampleModal"> إضافة منتج </a>
				</div>
				
		</div>
			<div class="card-body">
				<div class="table-responsive">
					<table id="example1" class="table key-buttons text-md-nowrap" data-page-length='50'>
						<thead>
							<tr>
								<th class="border-bottom-0">#</th>
								<th class="border-bottom-0">اسم المنتج</th>
								<th class="border-bottom-0">اسم القسم</th>
								<th class="border-bottom-0">ملاحظات</th>
								<th class="border-bottom-0">العمليات</th>

							</tr>
						</thead>
						<tbody>
							<?php $i = 0; ?>
							@foreach ($products as $Product)
								<?php $i++; ?>
								<tr>
									<td>{{ $i }}</td>
									<td>{{ $Product->Product_name }}</td>
									<td>{{ $Product->section->section_name }}</td>
									<td>{{ $Product->description }}</td>
									<td>
										
											<button class="modal-effect btn btn-sm btn-info"
												data-name="{{ $Product->Product_name }}" data-pro_id="{{ $Product->id }}"
												data-section_name="{{ $Product->section->section_name }}"
												data-description="{{ $Product->description }}" data-toggle="modal"
												data-target="#edit_Product"><i class="las la-pen"></i></button>
									
											<button class="modal-effect btn btn-sm btn-danger" data-pro_id="{{ $Product->id }}"
												data-name="{{ $Product->Product_name }}" data-toggle="modal"
												data-target="#modaldemo9"><i
												class="las la-trash"></i></button>
										

									</td>
								</tr>
							@endforeach
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
 
	<!-- add -->
	<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
		aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">اضافة منتج</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form action="{{ route('products.store') }}" method="post">
					{{ csrf_field() }}
					<div class="modal-body">
						<div class="form-group">
							<label for="exampleInputEmail1">اسم المنتج</label>
							<input type="text" class="form-control" id="Product_name" name="Product_name" required>
						</div>

						<label class="my-1 mr-2" for="inlineFormCustomSelectPref">القسم</label>
						<select name="section_id" id="section_id" class="form-control" required>
							<option value="" selected disabled> --حدد القسم--</option>
							@foreach ($sections as $section)
								<option value="{{ $section->id }}">{{ $section->section_name }}</option>
							@endforeach
						</select>

						<div class="form-group">
							<label for="exampleFormControlTextarea1">ملاحظات</label>
							<textarea class="form-control" id="description" name="description" rows="3"></textarea>
						</div>

					</div>
					<div class="modal-footer">
						<button type="submit" class="btn btn-primary">تاكيد</button>
						<button type="button" class="btn btn-secondary" data-dismiss="modal">اغلاق</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- edit -->
	<div class="modal fade" id="edit_Product" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
		aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">تعديل المنتج</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form action="{{ route('products.update') }}" method="post">
					{{ method_field('PUT') }}
					{{ csrf_field() }}
					<div class="modal-body">

						<div class="form-group">
							<label for="title">اسم المنتج :</label>

							<input type="hidden" class="form-control" name="pro_id" id="pro_id">

							<input type="text" class="form-control" name="Product_name" id="Product_name">
						</div>

						<label class="my-1 mr-2" for="inlineFormCustomSelectPref">القسم</label>
						<select name="section_name" id="section_name" class="form-control" required>
							 {{-- <option value="{{ $section->section_name }}" selected disabled>{{ $section->section_name }}</option> --}}
							@foreach ($sections as $s)
								<option> 
									{{ $s->section_name }}
									
								</option>
							@endforeach
						</select>

						<div class="form-group">
							<label for="des">ملاحظات :</label>
							<textarea name="description" cols="20" rows="5" id='description'
								class="form-control"></textarea>
						</div>

					</div>
					<div class="modal-footer">
						<button type="submit" class="btn btn-primary">تعديل البيانات</button>
						<button type="button" class="btn btn-secondary" data-dismiss="modal">اغلاق</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- delete -->
	<div class="modal fade" id="modaldemo9" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
		aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title">حذف المنتج</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<form action="{{route('products.destroy')}}" method="post">
					{{ method_field('delete') }}
					{{ csrf_field() }}
					<div class="modal-body">
						<p>هل انت متاكد من عملية الحذف ؟</p><br>
						<input type="hidden" name="pro_id" id="pro_id" value="">
						
						<input type="text" class="form-control" name="Product_name" id="Product_name" readonly>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">الغاء</button>
						<button type="submit" class="btn btn-danger">تاكيد</button>
					</div>
				</form>
			</div>
		</div>
	</div> 


</div>
<!-- row closed -->			
       
@endsection
@section('js')
<script src="{{URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/dataTables.dataTables.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/dataTables.responsive.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/responsive.dataTables.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/jquery.dataTables.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/dataTables.buttons.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/buttons.bootstrap4.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/jszip.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/pdfmake.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/vfs_fonts.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/buttons.html5.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/buttons.print.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/buttons.colVis.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/dataTables.responsive.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/responsive.bootstrap4.min.js')}}"></script>
<!--Internal  Datatable js -->
<script src="{{URL::asset('assets/js/table-data.js')}}"></script>

<script src="{{URL::asset('assets/js/modal.js')}}"></script>

<script>
    $('#edit_Product').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget)
        var pro_id = button.data('pro_id')
        var Product_name = button.data('name')
        var section_name = button.data('section_name')
        var description = button.data('description')
        var modal = $(this)
        modal.find('.modal-body #pro_id').val(pro_id);
        modal.find('.modal-body #Product_name').val(Product_name);
        modal.find('.modal-body #section_name').val(section_name);
        modal.find('.modal-body #description').val(description);
    })

</script>

<script>
    $('#modaldemo9').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget)
        var id = button.data('pro_id')
        var Product_name = button.data('name')
		
        var modal = $(this)
        modal.find('.modal-body #pro_id').val(id);
        modal.find('.modal-body #Product_name').val(Product_name);
		
    })

</script>
@endsection