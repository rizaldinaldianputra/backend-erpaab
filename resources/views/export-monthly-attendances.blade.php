<table border="1" style="white-space: nowrap;">
    <tbody>
        <tr>
            <td colspan="{{ count($period) * 4 + 1 }}" style="text-align: center;">ATTENDANCES MONTHLY</td>
        </tr>
        <tr>
            <td colspan="{{ count($period) * 4 + 1 }}" style="text-align: center;">{{ $start_date }} s.d.
                {{ $end_date }}</td>
        </tr>
        <tr>
            <td>Employee Name</td>
            @foreach ($period as $item)
                <td colspan="4" style="text-align: center;">{{ $item->format('Y/m/d') }}</td>
            @endforeach
        </tr>
        <tr>
            <td></td>
            @foreach ($period as $item)
                <td>Clock In</td>
                <td>Lokasi Attendance Clock in</td>
                <td>Clock Out</td>
                <td>Lokasi Attendance Clock out</td>
            @endforeach
        </tr>
        @foreach ($data as $item)
            <tr>
                <td>{{ $item['employee_name'] }}</td>
                @foreach ($item['attendances'] as $attendance)
                    <td>{{ $attendance['clock_in'] ?? '-' }}</td>
                    <td style="background-color: {{ !empty($attendance['address_clock_in']) && $attendance['address_clock_in'] !== '-' ? ($attendance['outside_radius_clock_in'] === 'Yes' ? 'green' : 'red') : 'transparent' }}; color: white; padding: 8px;">
                        {{ !empty($attendance['address_clock_in']) && $attendance['address_clock_in'] !== '-'
                            ? (strlen($attendance['address_clock_in']) > 40
                                ? substr($attendance['address_clock_in'], 0, 40) . '...'
                                : $attendance['address_clock_in'])
                            : '-'
                        }}
                    </td>



                    <td>{{ $attendance['clock_out'] ?? '-' }}</td>
                    <td style="background-color: {{ !empty($attendance['address_clock_out']) && $attendance['address_clock_out'] !== '-' ? ($attendance['outside_radius_clock_out'] === 'Yes' ? 'green' : 'red') : 'transparent' }}; color: white; padding: 8px;">
                        {{ !empty($attendance['address_clock_out']) && $attendance['address_clock_out'] !== '-'
                            ? (strlen($attendance['address_clock_out']) > 40
                                ? substr($attendance['address_clock_out'], 0, 40) . '...'
                                : $attendance['address_clock_out'])
                            : '-'
                        }}
                    </td>

                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>
