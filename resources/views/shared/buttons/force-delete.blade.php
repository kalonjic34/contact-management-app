 <form action="{{ $action }}" onsubmit="return confirm('your data will be removed permanently. are you sure?')" method="POST" style="display: inline">
        @csrf
        @method('delete')
            <button type="submit" href="#" class="btn btn-sm btn-circle btn-outline-danger" title="Delete permanently"><i class="fa fa-times"></i></button>
</form>