 <tr>
    <th scope="row" class="text-muted">{{ $contacts->firstItem()+$index}}</th>
        <td>{{ $contact->first_name }}</td>
        <td>{{ $contact->last_name}}</td>
        <td><span class="text-decoration-none text-dark">{{ $contact->email }}</span></td>
        <td><span class="badge bg-light text-dark rounded-pill px-2 py-1">{{ $contact->company->name }}</span></td>
        <td class="text-end" width="170">
            <div class="d-flex justify-content-end gap-2">
            @if ($show_trash_buttons)
                @include('shared.buttons.restore',['action' => route('contacts.restore', $contact->id)])
                @include('shared.buttons.force-delete',['action' => route('contacts.force-delete', $contact->id)])

            @else
            <a href="{{ route('contacts.show',$contact->id) }}" class="btn btn-sm btn-circle btn-outline-info" title="Show"><i class="fa fa-eye"></i></a>
            <a href="{{ route('contacts.edit', $contact->id) }}" class="btn btn-sm btn-circle btn-outline-secondary" title="Edit"><i class="fa fa-edit"></i></a>
            @include('shared.buttons.destroy',['action' => route('contacts.destroy', $contact->id)])
            @endif
            </div>
        </td>
    </tr>