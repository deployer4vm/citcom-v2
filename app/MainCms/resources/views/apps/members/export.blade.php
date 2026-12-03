<html>

<body>
    <table border="1">
        <thead>
            <tr>
                <th>#</th>
                <th>@lang('user.data.field_name.username')</th>
                <th>@lang('member.data.field_name.company_name')</th>
                <th>@lang('member.data.field_name.company_type')</th>
                <th>@lang('member.data.field_name.business_cores')</th>
                <th>@lang('member.category.name')</th>
                <th>@lang('member.stack.name')</th>
                <th>@lang('member.data.field_name.province_id')</th>
                <th>@lang('member.data.field_name.city_id')</th>
                <th>@lang('member.data.field_name.address')</th>
                <th>@lang('member.data.field_name.company_website')</th>
                <th>@lang('member.data.field_name.company_email')</th>
                <th>@lang('member.data.field_name.company_phone')</th>
                <th>@lang('member.data.field_name.year_start')</th>
                <th>@lang('member.data.field_name.number_of_employees')</th>
                <th>@lang('member.data.field_name.c_level_person')</th>
                <th>@lang('member.data.field_name.url_compro')</th>
                <th>@lang('member.data.field_name.social_media')</th>
                <th>@lang('member.data.field_name.revenue')</th>
                <th>@lang('member.data.field_name.funding')</th>
                <th>@lang('member.data.field_name.intro')</th>
                <th>@lang('member.data.field_name.description')</th>
                <th>@lang('member.data.field_name.it_training')</th>
                <th>@lang('member.data.field_name.it_hardware')</th>
                <th>@lang('member.data.field_name.reasons')</th>
                <th>@lang('member.data.field_name.expectations')</th>
                <th>@lang('member.data.field_name.contributions')</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $key => $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->user->username }}</td>
                    <td>{{ $item['company_name'] }}</td>
                    <td>{{ $item->company_type }}</td>
                    <td>
                        @if (!empty($item->industry_id))
                            {{ implode(', ', array_column($item->industry()->toArray(), 'name')) }}
                        @endif
                    </td>
                    <td>
                        @if (!empty($item->category_id))
                            {{ implode(', ', array_column($item->category()->toArray(), 'name')) }}
                        @endif
                    </td>
                    <td>
                        @if (!empty($item->stack_id))
                            {{ implode(', ', array_column($item->stack()->toArray(), 'name')) }}
                        @endif
                    </td>
                    <td>{{ $item->province->name }}</td>
                    <td>{{ $item->city->name }}</td>
                    <td>{{ $item->company_address }}
                        <br>
                        {{ $item->lat . ', ' . $item->long }}
                    </td>
                    <td>{{ $item->company_website }}</td>
                    <td>{{ $item->company_email }}</td>
                    <td>{{ $item->company_phone }}</td>
                    <td>{{ $item->year_start }}</td>
                    <td>@lang('member.data.label.employees_count.' . $item['number_of_employees'])</td>
                    <td>
                        {{ 'Name : ' . $item->c_level_name }}
                        <br>
                        {{ 'Position : ' . $item->c_level_position }}
                        <br>{{ 'Email : ' . $item->c_level_email }}
                        <br>
                        {{ 'Phone : ' . $item->c_level_phone }}
                        <br>
                        @if ($item['c_level_others'] != null)
                            @foreach ($item['c_level_others'] as $kperson => $cperson)
                                {{ 'Name : ' . $cperson['name'] }} <br>
                                {{ 'Position : ' . $cperson['position'] }} <br>
                                {{ 'Email : ' . $cperson['email'] }} <br>
                                {{ 'Phne : ' . $cperson['phone'] }} <br>
                            @endforeach
                        @endif
                    </td>
                    <td>{{ $item->url_compro }}</td>
                    <td>
                        @foreach ($item['social_media'] as $k => $sosmed)
                            {{ $k . ': ' . $sosmed }} <br>
                        @endforeach
                    </td>
                    <td>
                        {{ $item['revenue'] == null ? '-' : ($item['revenue'] == 1 ? '< 5M' : ($item['revenue'] == 2 ? '5-15 M' : ($item['revenue'] == 3 ? '15-50 M' : '> 50M')) ) }}
                    </td>
                    <td>{{ $item->funding }}</td>
                    <td>{{ $item->fieldLang()['intro'] ?? '' }}</td>
                    <td>{{ $item->fieldLang()['description'] ?? '' }}</td>
                    <td>{{ $item->fieldLang()['it_training'] ?? '' }}</td>
                    <td>{{ $item->fieldLang()['it_hardware_procurement'] ?? '' }}</td>
                    <td>{{ $item->fieldLang()['reasons'] ?? '' }}</td>
                    <td>{{ $item->fieldLang()['expectations'] ?? '' }}</td>
                    <td>{{ $item->fieldLang()['contributions'] ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
