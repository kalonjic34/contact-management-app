    <select class="custom-select search-select" name="company_id" onchange="this.form.submit()">
    <option value="" selected>All Companies</option>
       @foreach ($companies as $id => $company)
            @php
                $companyId = is_object($company) ? $company->id : $id;
                $companyName = is_object($company) ? $company->name : $company;
            @endphp
            <option value="{{ $companyId }}" @selected($companyId == request()->query('company_id'))>
                {{ $companyName }}
            </option>
        @endforeach
</select>