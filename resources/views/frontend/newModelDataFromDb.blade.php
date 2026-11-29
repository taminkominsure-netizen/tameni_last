{{-- Partial view: Rendered via AJAX by ViolationController::checkStatus() --}}
<div class="violation-data-container p-3">
    @if ($ViolationInfo)
        <div class="table-responsive">
            <table class="table table-bordered table-sm" dir="rtl">
                <tbody>
                    @if ($ViolationInfo->violation_number)
                        <tr>
                            <th class="bg-light" style="width: 40%;">رقم المخالفة</th>
                            <td>{{ $ViolationInfo->violation_number }}</td>
                        </tr>
                    @endif

                    @if ($ViolationInfo->violation_type_desc_ar)
                        <tr>
                            <th class="bg-light">نوع المخالفة</th>
                            <td>{{ $ViolationInfo->violation_type_desc_ar }}</td>
                        </tr>
                    @endif

                    @if ($ViolationInfo->violation_status_desc_ar)
                        <tr>
                            <th class="bg-light">حالة المخالفة</th>
                            <td>{{ $ViolationInfo->violation_status_desc_ar }}</td>
                        </tr>
                    @endif

                    @if ($ViolationInfo->violation_city)
                        <tr>
                            <th class="bg-light">مدينة المخالفة</th>
                            <td>{{ $ViolationInfo->violation_city }}</td>
                        </tr>
                    @endif

                    @if ($ViolationInfo->place_happend)
                        <tr>
                            <th class="bg-light">مكان المخالفة</th>
                            <td>{{ $ViolationInfo->place_happend }}</td>
                        </tr>
                    @endif

                    @if ($ViolationInfo->violation_date)
                        <tr>
                            <th class="bg-light">تاريخ المخالفة</th>
                            <td>{{ $ViolationInfo->violation_date }}</td>
                        </tr>
                    @endif

                    @if ($ViolationInfo->violation_string_h)
                        <tr>
                            <th class="bg-light">التاريخ الهجري</th>
                            <td>{{ $ViolationInfo->violation_string_h }}</td>
                        </tr>
                    @endif

                    @if ($ViolationInfo->vehicle_plate)
                        <tr>
                            <th class="bg-light">لوحة المركبة</th>
                            <td>{{ $ViolationInfo->vehicle_plate }}</td>
                        </tr>
                    @endif

                    @if ($ViolationInfo->vehicle_make || $ViolationInfo->vehicle_model)
                        <tr>
                            <th class="bg-light">نوع المركبة</th>
                            <td>{{ $ViolationInfo->vehicle_make }} {{ $ViolationInfo->vehicle_model }}</td>
                        </tr>
                    @endif

                    @if ($ViolationInfo->total_fine_items_amount)
                        <tr>
                            <th class="bg-light">مبلغ الغرامة</th>
                            <td>{{ $ViolationInfo->total_fine_items_amount }} ريال</td>
                        </tr>
                    @endif

                    @if ($ViolationInfo->fine_group_description)
                        <tr>
                            <th class="bg-light">وصف الغرامة</th>
                            <td>{{ $ViolationInfo->fine_group_description }}</td>
                        </tr>
                    @endif

                    @if ($ViolationInfo->street_name)
                        <tr>
                            <th class="bg-light">اسم الشارع</th>
                            <td>{{ $ViolationInfo->street_name }}</td>
                        </tr>
                    @endif

                    @if ($ViolationInfo->street_speed && $ViolationInfo->vehicle_speed)
                        <tr>
                            <th class="bg-light">السرعة المحددة / سرعة المركبة</th>
                            <td>{{ $ViolationInfo->street_speed }} / {{ $ViolationInfo->vehicle_speed }} كم/س</td>
                        </tr>
                    @endif

                    @if ($ViolationInfo->detection_center_name)
                        <tr>
                            <th class="bg-light">جهة الرصد</th>
                            <td>{{ $ViolationInfo->detection_center_name }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-warning text-center" dir="rtl">
            لا توجد بيانات مخالفات.
        </div>
    @endif
</div>
