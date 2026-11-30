<tr>
        <th scope="row" class="text-muted">{{ $companies->firstItem() + $index }}</th>
        <td>{{ $company->name }}</td>
        <td>{{ $company->website }}</td>
        <td>{{ $company->email }}</td>
        <td><a href="{{ route('contacts.index', ['companies' => $company->id]) }}">{{ $company->contacts->count() }}</a></td>
        <td class="text-end" width="170">
            <div class="d-flex justify-content-end gap-2">
            @if ($show_trash_buttons)
                <form action="{{ route('companies.restore',$company->id) }}" method="POST" style="display: inline">
                @csrf
                @method('delete')
                <button type="submit" href="#" class="btn btn-sm btn-circle btn-outline-info" title="Restore"><i class="fa fa-undo"></i></button>
            </form>
                <form action="{{ route('companies.force-delete',$company->id) }}" onsubmit="return confirm('your data will be removed permanently. are you sure?')" method="POST" style="display: inline">
                @csrf
                @method('delete')
                <button type="submit" href="#" class="btn btn-sm btn-circle btn-outline-danger" title="Delete permanently"><i class="fa fa-times"></i></button>
            </form>
            @else
            <a href="{{ route('companies.show',$company->id) }}" class="btn btn-sm btn-circle btn-outline-info" title="Show"><i class="fa fa-eye"></i></a>
            <a href="{{ route('companies.edit', $company->id) }}" class="btn btn-sm btn-circle btn-outline-secondary" title="Edit"><i class="fa fa-edit"></i></a>
            <form action="{{ route('companies.destroy',$company->id) }}" method="POST" style="display: inline">
                @csrf
                @method('delete')
                <button type="submit" href="#" class="btn btn-sm btn-circle btn-outline-danger" title="Delete"><i class="fa fa-trash"></i></button>
            </form>
            @endif
            </div>
        </td>
    </tr>