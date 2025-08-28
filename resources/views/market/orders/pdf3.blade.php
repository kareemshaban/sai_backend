@extends('layouts.app')

@section('content')
<div class="page-header page-header-light">
    <div class="page-header-content header-elements-lg-inline">
        <div class="page-title d-flex">
            <h4><i class="icon-arrow-right6 mr-2"></i> <span class="font-weight-semibold">{{ $page_name }}</h4>
            <a href="#" class="header-elements-toggle text-body d-lg-none"><i class="icon-more"></i></a>
        </div>
    </div>

    <div class="breadcrumb-line breadcrumb-line-light header-elements-lg-inline">
        <div class="d-flex">
            <div class="breadcrumb">
                <a href="{{ route('admin.home') }}" class="breadcrumb-item"><i class="icon-home2 mr-2"></i> {{ trans('dashboard.home') }}</a>
                 <a href="{{route('admin.orders',$order->statue)}}" class="breadcrumb-item">{{"#".$order->id }}</a>
                <a href="#" class="breadcrumb-item active-page">{{ $page_name }}</a>
            </div>
        </div>
    </div>
</div>

		<!-- Content area -->
		<div class="content" >

			<!-- Invoice template -->
			<div class="card">
				<div class="card-header bg-transparent header-elements-inline py-0">
					<h6 class="card-title py-3">{{trans('dashboard.invoice')}}</h6>
					<div class="header-elements">
						<a type="button" class="btn btn-light btn-sm" href="{{ route('admin.convert.pdf',$order->id) }}"><i class="icon-file-check mr-2"></i> {{trans('dashboard.save')}}</a>
                	</div>
				</div>

                <div id="printable-area">

                    <div class="card-body" >
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-4">
                                    <img src="{{ asset('dashboard-assets/global_assets/images/qparts_logo.png') }}" class="mb-3 mt-2" alt="" style="width: 120px;">
                                    <ul class="list list-unstyled mb-0">
                                        <li>Qparts company</li>
                                        <li>Qatar, Aldoha</li>
                                        <li style="direction : ltr;" class="phone-number">+974-509-88700</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="mb-4">
                                    <div class="text-sm-right">
                                        <h4 class="text-primary mb-2 mt-lg-2">{{trans('dashboard.invoice_title').' #'.$order->id}}</h4>
                                        <ul class="list list-unstyled mb-0">
                                            <li>Date: <span class="font-weight-semibold">{{$order->created_at->toFormattedDateString()}}</span></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-lg-flex flex-lg-wrap">
                            <div class="mb-4 mb-lg-2">
                                <span class="text-muted">{{trans('dashboard.invoice_to')}}:</span>
                                <ul class="list list-unstyled mb-0">
                                    <li><h5 class="my-2">{{$order->user->name}}</h5></li>
                                    <li><span class="font-weight-semibold">{{trans('dashboard.address')}}</span></li>
                                    <li>{{$order->address->country->city->name.' , '.$order->address->country->name}}</li>
                                    <li>{{ $order->address->street != null ? $order->address->street : " "}}</li>
                                    <li>{{ $order->address->building != null ? $order->address->building : " "}}</li>
                                    <li style="direction:ltr;">{{$order->user->phone}}</li>

                                    @if($order->user->email != null)
                                    <li><a href="#">{{$order->user->email}}</a></li>
                                    @endif

                                </ul>
                            </div>



                            <div class="mb-2 ml-auto">
                                <span class="text-muted">{{trans('dashboard.payment_details')}}:</span>
                                <div class="d-flex flex-wrap wmin-lg-400">
                                    <ul class="list list-unstyled mb-0">
                                        <li><h5 class="my-2">{{trans('dashboard.total_price')}}:</h5></li>
                                        <li>{{trans('dashboard.bank_name')}}:</li>
                                        <li>{{trans('dashboard.payment_type')}}:</li>
                                        <li>{{trans('dashboard.payment_statue')}}:</li>
                                    </ul>

                                    <ul class="list list-unstyled text-right mb-0 ml-auto">
                                        <li><h5 class="font-weight-semibold my-2">{{trans('dashboard.qar').' '.$order->total_price}}</h5></li>
                                        <li><span class="font-weight-semibold">{{trans('dashboard.bank')}}</span></li>
                                        <li>{{$order->payment_type->type}}</li>
                                        <li>{{ trans('dashboard.'.$order->payment_statue)  }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-lg">
                            <thead>
                                <tr>
                                    <th>{{trans('dashboard.product_details')}}</th>
                                    <th>{{trans('dashboard.image')}}</th>
                                    <th>{{trans('dashboard.price')}}</th>
                                    <th>{{trans('dashboard.quantity')}}</th>
                                    <th>{{trans('dashboard.total_price')}}</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach($order->order_products as $order_product)
                                 
                                   @php
                                    $values = [];
                                    if($order_product->product_quantity_id != null){
                                       $product_data =  App\Models\ProductQuantity::where('id',$order_product->product_quantity_id)->first();
                                       
                                       $keys = collect($product_data->option_value_id)->keys();
                                       
                                        foreach($keys as $key){
                
                                            $value = collect($product_data->option_value_id)[$key];
                                            $option_val = App\Models\OptionValue::find($key)->name;
                                            $option_name = App\Models\Option::find($value)->name;
                                            $price = $product_data->buy_price;
                                            
                                
                                            array_push($values,["name" => $option_name,"value"=>$option_val,"price"=>$price]);
                                        }
                                       
                                    }
                                   @endphp
                                
                                    <tr>
                                        <td>
                                            <h6 class="mb-0"><a href="{{route('admin.product',$order_product->product->id)}}">{{$order_product->product->name}}</a></h6>
                                            
                                        @php
                                          $check_box_name = [];
                                          $check_box_price = [];
                                          if($order_product->order_details != null){
    
                                                $keys = $order_product->order_details;
                                    
                                                foreach($keys as $key){
                                                    $key_arr = collect($key);
                                                    
                                                    foreach($key_arr as $k => $v){
                                                    
                                                        if($v == true){
                                                        
                                                            $option_name = App\Models\Option::find($k);
                                                            
                                    
                                                            array_push($check_box_name,["name" => $option_name->name,"price"=>$option_name->price] );
                                                            
                                                          
                                                            
                                                        }
                                                    }
                                                 }
                                            }
                                        @endphp
                                            
                                            @if(count($values) > 0)
                                                <p  >{{trans('dashboard.product_options')}} {{"(".trans('dashboard.required').")"}} : </p>
                                                <ul class="list mb-0">
                                                    @foreach($values as $value)
                                            
                                                       <li class="text-muted">{{$value["name"] .": ".$value["value"] ." : ".$value["price"]."  ".trans("dashboard.qar")}}</li>
    
                                                    @endforeach
                                                 </ul>
                                            @endif
                                            
                                            <br>
                                            
                                            @if( count($check_box_name) > 0 )
                                               <p >{{trans('dashboard.product_options')}} {{"(".trans('dashboard.optional').")"}} : </p>
                                               <ul class="list mb-0">
                                                    @foreach($check_box_name as $val)
                                                        <li class="text-muted">{{ $val["name"] ." : ".$val["price"]."  ".trans("dashboard.qar")}}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                            
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <a href="#" class="mr-3">
                                                    <img src="{{$order_product->product->images[0]->image}}" width="32" height="32" alt="">
                                                </a>
                                            </div>
                                        </td>
                                        <td>{{trans('dashboard.qar').' '.floor($order_product->product_price/$order_product->quantity)}}</td>
                                        <td>{{$order_product->quantity}}</td>
                                        <td><span class="font-weight-semibold">{{trans('dashboard.qar').' '.$order_product->product_price}}</span></td>
                                    </tr>
                                @endforeach



                            </tbody>
                        </table>
                    </div>

                    <div class="card-body">
                        <div class="d-lg-flex flex-lg-wrap">


                            <div class="pt-2 mb-3 wmin-lg-400 ml-auto">
                                <h6 class="mb-3">{{trans('dashboard.grand_total')}}</h6>
                                <div class="table-responsive">
                                    <table class="table">
                                        <tbody>
                                            <tr>
                                                <th>{{trans('dashboard.subtotal')}}:</th>
                                                <td class="text-right">{{trans('dashboard.qar').' '.$order->products_cost}}</td>
                                            </tr>
                                            
                                            <tr>
                                                <th>{{trans('dashboard.delivery_cost')}}:</th>
                                                <td class="text-right">{{trans('dashboard.qar').' '.$order->delivery_cost}}</td>
                                            </tr>
                                            
                                            @if($order->discount != null)
                                            <tr>
                                                <th>{{trans('dashboard.discount')}}:</th>
                                                <td class="text-right">{{trans('dashboard.qar').' '.$order->discount}}</td>
                                            </tr>
                                            @endif

                                            <tr>
                                                <th>{{trans('dashboard.total_price')}}:</th>
                                                <td class="text-right text-primary"><h5 class="font-weight-semibold">{{trans('dashboard.qar').' '.$order->total_price}}</h5></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                {{-- <div class="text-right mt-3">
                                    <button type="button" class="btn btn-primary btn-labeled btn-labeled-left"><b><i class="icon-paperplane"></i></b> Send invoice</button>
                                </div> --}}
                            </div>
                        </div>
                    </div>

                </div>

			</div>
			<!-- /invoice template -->

		</div>
		<!-- /content area -->

@endsection
@push('scripts')
<script>

   window.jsPDF = window.jspdf.jsPDF;

    // Convert HTML content to PDF
    // function Convert_HTML_To_PDF() {
    //     console.log("hello....");
    //     var doc = new jsPDF();

    //     // Source HTMLElement or a string containing HTML.
    //     var elementHTML = document.querySelector("#printable-area");

    //     doc.html(elementHTML, {
    //         callback: function(doc) {
    //             // Save the PDF
    //             doc.save('document-html.pdf');
    //         },
    //         margin: [10, 10, 10, 10],
    //         autoPaging: 'text',
    //         x: 0,
    //         y: 0,
    //         width: 190, //target width in the PDF document
    //         windowWidth: 675 //window width in CSS pixels
    //     });
    // }
    function Convert_HTML_To_PDF() {
    const myDiv = document.getElementById("printable-area");

        html2canvas(myDiv)
        .then((canvas) => {
            const canvasData = canvas.toDataURL("image/jpeg", 1.0);
            const canvasWidth = canvas.width;
            const canvasHeight = canvas.height;
            const pdf = new jsPDF("l", "pt", "a4");
            pdf.addImage(canvasData, "JPEG", 0, 0, 800, 600, "", "NONE");
            pdf.save("myPdf.pdf");
            }
        )
    }

</script>
@endpush


