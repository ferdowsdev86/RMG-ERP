<div class="row" id="size-group-content-result">
    @foreach ( $styleSizeGroup as $size)
    <div class="col-4 border">
        <div class="d-flex flex-row">
            <div class="w-50">{{ $size->mr_product_pallete_name??null }}</div>
            <div class="w-50">
                <input class="w-100 rounded text-center" type="number" name="size_qty[{{ $size->id }}]">
            </div>
        </div>
    </div>
    @endforeach
</div>
