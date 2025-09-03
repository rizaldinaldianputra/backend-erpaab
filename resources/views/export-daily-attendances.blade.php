<table border="1" style="white-space: nowrap;">
    <tbody>
        <tr>
            <td colspan="8" style="text-align: center;">ATTENDANCES DAILY</td>
        </tr>
        <tr>
            <td colspan="8" style="text-align: center;">{{ $date }}</td>
        </tr>
        <tr>
            <td>Employee Name</td>
            <td>Type</td>
            <td>Schedule</td>
            <td>Clock In</td>
            <td>Lokasi Attendance Clock in</td>
            <td>Clock Out</td>
            <td>Lokasi Attendance Clock in</td>
            <td>Date</td>
        </tr>
        @foreach ($data as $item)
            <tr>
                <td>{{ $item['employee_name'] }}</td>
                <td>
                    @if ($item['attendances']['status'] != 'unassigned')
                        <span>{{ $item['attendances']['status'] }}</span>
                    @else
                        <span>-</span>
                    @endif
                </td>
                <td>
                    @if (isset($item['schedules']) && isset($item['schedules']['shift_detail']))
                        <span>{{ $item['schedules']['shift_detail']['start_time'] }} -
                            {{ $item['schedules']['shift_detail']['end_time'] }}</span>
                    @else
                        <span>-</span>
                    @endif
                </td>
                <td>
                    @if (isset($item['attendances']['clock_in']) && $item['attendances']['clock_in'] != '-')
                        <span>{{ $item['attendances']['clock_in'] }}</span>
                    @else
                        <span>-</span>
                    @endif
                </td>
                <td style="
                @php
                    if (!empty($item['attendances']['address_clock_in']) && $item['attendances']['address_clock_in'] !== '-') {
                        echo 'background-color: ' . ($item['attendances']['outside_radius_clock_in'] == 'Yes' ? 'green' : 'red') . '; color: white;';
                    }
                @endphp
            ">
                @if (!empty($item['attendances']['address_clock_in']) && $item['attendances']['address_clock_in'] !== '-')
                    {!! nl2br(e(wordwrap($item['attendances']['address_clock_in'], 40, "\n", true))) !!}
                @else
                    <span>-</span>
                @endif
            </td>



                <td>
                    @if (isset($item['attendances']['clock_out']) && $item['attendances']['clock_out'] != '-')
                        <span>{{ $item['attendances']['clock_out'] }}</span>
                    @else
                        <span>-</span>
                    @endif
                </td>
                <td style="
                @php
                    if (!empty($item['attendances']['address_clock_out']) && $item['attendances']['address_clock_out'] !== '-') {
                        echo 'background-color: ' . ($item['attendances']['outside_radius_clock_out'] == 'Yes' ? 'green' : 'red') . '; color: white;';
                    }
                @endphp
            ">
                @if (!empty($item['attendances']['address_clock_out']) && $item['attendances']['address_clock_out'] !== '-')
                    {!! nl2br(e(wordwrap($item['attendances']['address_clock_out'], 40, "\n", true))) !!}
                @else
                    <span>-</span>
                @endif
            </td>



                <td>{{ $date }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
