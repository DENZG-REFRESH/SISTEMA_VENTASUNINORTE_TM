var tabla;

function init(){
    $("#producto_form").on("submit",function(e){
        guardaryeditar(e);	
    });
}

$(document).ready(function(){ 
    tabla=$('#producto_data').dataTable({
		"aProcessing": true,//Activamos el procesamiento del datatables
	    "aServerSide": true,//Paginación y filtrado realizados por el servidor
	    dom: 'Bfrtip',//Definimos los elementos del control de tabla
	    buttons: [
		            'copyHtml5',
		            'excelHtml5',
		            'csvHtml5',
		            'pdf'
		        ],
        "ajax":{
            url: '../../controller/producto.php?op=listar',
            type : "get",
            dataType : "json",
            error: function(e){
                console.log(e.responseText);	
            }
        },
		"bDestroy": true,
		"responsive": true,
		"bInfo":true,
		"iDisplayLength": 10,//Por cada 10 registros hace una paginación
	    "order": [[ 0, "asc" ]],//Ordenar (columna,orden)
	    "language": {
            "sProcessing":     "Procesando...",
            "sLengthMenu":     "Mostrar _MENU_ registros",
            "sZeroRecords":    "No se encontraron resultados",
            "sEmptyTable":     "Ningún dato disponible en esta tabla",
            "sInfo":           "Mostrando un total de _TOTAL_ registros",
            "sInfoEmpty":      "Mostrando un total de 0 registros",
            "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
            "sInfoPostFix":    "",
            "sSearch":         "Buscar:",
            "sUrl":            "",
            "sInfoThousands":  ",",
            "sLoadingRecords": "Cargando...",
            "oPaginate": {
                "sFirst":    "Primero",
                "sLast":     "Último",
                "sNext":     "Siguiente",
                "sPrevious": "Anterior"
            },
            "oAria": {
                "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                "sSortDescending": ": Activar para ordenar la columna de manera descendente"
            }
		}
	}).DataTable();
});

function guardaryeditar(e){
    e.preventDefault();
    var formData = new FormData($("#producto_form")[0]);
    $.ajax({
        url: "../../controller/producto.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(datos){

            $('#producto_form')[0].reset();
            $("#modalmantenimiento").modal('hide');
            $('#producto_data').DataTable().ajax.reload();

            swal.fire(
                'Registro!',
                'El registro se guardó correctamente.',
                'success'
            )

            cerrarModalProducto();
        }
    });
}

function editar(prod_id){
    $.post("../../controller/producto.php?op=mostrar", {prod_id: prod_id}, function(data){
        try {
            var producto = typeof data === "string" ? JSON.parse(data) : data;

            if (!producto || !producto.prod_id) {
                swal.fire('Atención', 'No se encontró el producto.', 'warning');
                return;
            }

            $('#prod_id').val(producto.prod_id);
            $('#producto_form [name="prod_nom"]').val(producto.prod_nom);
            $('#mdltitulo').html('Editar Producto');
            $('#modalmantenimiento').modal('show');
        } catch (error) {
            console.error(error);
            swal.fire('Error', 'No fue posible cargar el producto.', 'error');
        }
    }).fail(function(xhr){
        console.error(xhr.responseText);
        swal.fire('Error', 'No fue posible cargar el producto.', 'error');
    });
	abrirModalProducto();
}

function eliminar(prod_id){
    swal.fire({
        title: 'CRUD',
        text: "Desea Eliminar el Registro?",
        icon: 'error',
        showCancelButton: true,
        confirmButtonText: 'Si',
        cancelButtonText: 'No',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {

            $.post("../../controller/producto.php?op=eliminar",{prod_id:prod_id},function (data) {

                
            $('#producto_data').DataTable().ajax.reload();	

            swal.fire(
                'Eliminado!',
                'El registro se elimino correctamente.',
                'success'
            )
            });
        }
    })
}

$(document).on("click", "[data-dismiss='modal']", function(){
    cerrarModalProducto();
});

$(document).on("click","#btnNuevo", function(){
    $('#producto_form')[0].reset();
    $('#prod_id').val('');
    $('#mdltitulo').html('Nuevo Registro');
    $('#modalmantenimiento').modal('show');
	abrirModalProducto();
});

function abrirModalProducto(){
    var $modal = $('#modalmantenimiento');
    $modal.addClass('show').attr('aria-modal', 'true').attr('aria-hidden', 'false').css({display:'block', paddingRight:'17px'});
    if ($('#modal-backdrop-producto').length === 0) {
        $('body').append('<div id="modal-backdrop-producto" class="modal-backdrop fade show"></div>');
    }
    $('body').addClass('modal-open');
}

function cerrarModalProducto(){
    $('#modalmantenimiento').removeClass('show').attr('aria-hidden', 'true').removeAttr('aria-modal').hide();
    $('#modal-backdrop-producto').remove();
    $('body').removeClass('modal-open').css('padding-right', '');
}

init();