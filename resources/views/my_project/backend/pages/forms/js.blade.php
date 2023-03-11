<script type="text/javascript">
    var holidays = $('.holidays').text().split(',');

    $('.mask-money').maskMoney();
    $('.select2').select2({
        dropdownParent: $('.jconfirm-box').parent()
    });
    $('.select2-multiple').select2({
        tags: true,
        dropdownParent: $('.jconfirm-box').parent()
    });

    $(document).ready(function() {

        $('.update-dates').change(function(event) {
            var start_date = $('.real_start_date').val();
            var end_date = $('.real_end_date').val();

            if($("#dependencies :selected").length > 0){
                var start_date = null;
                var end_date = null;
                
                $.each($("#dependencies :selected"), function(index, val) {
                    if(start_date == null){
                        start_date = $(this).attr('data-start-date');
                    }
                    
                    if(end_date == null){
                        end_date = $(this).attr('data-end-date');
                    }

                    if(Date.parse(start_date) < Date.parse($(this).attr('data-start-date'))){
                       start_date = $(this).attr('data-start-date');
                    }

                    if(Date.parse(end_date) < Date.parse($(this).attr('data-end-date'))){
                       end_date = $(this).attr('data-end-date');
                    }
                });

                if($('input[name="is_parallel"]:checked').val() == 1){
                    start_date = getEndDate(2, start_date);
                }else{
                    start_date = getEndDate(2, end_date);
                }

                end_date = getEndDate($('.days').val(), start_date);
            }

            $('.start_date').attr('min', start_date).val(start_date);
            $('.end_date').attr('min', start_date).val(end_date);
            $('.days').val(getDays(start_date, end_date));
            dateAlgorithm();
        });

        dateAlgorithm();

        var form = $('.jconfirm-form');
        var button = $('.jconfirm-save-button');

        form.submit(function(event) {
            event.preventDefault();
            submitForm(form, button);
        });
    });

    function dateAlgorithm(element = false){
        if(!element){
            var element = $('.start_date');
        }

        var algo_switch = 'start_date';
        if(element.hasClass('days')){
            algo_switch = 'days';
        }
        if(element.hasClass('end_date')){
            algo_switch = 'end_date';
        }

        var element_parent = element.parent().parent();
        var days = element_parent.find('.days');
        var start_date = element_parent.find('.start_date');
        var end_date = element_parent.find('.end_date');

        if(algo_switch == "days"){
            end_date.val(getEndDate(days.val(), start_date.val()));
        }

        if(algo_switch == "start_date"){
            end_date.val(getEndDate(days.val(), start_date.val()));
            days.val(getDays(start_date.val(), end_date.val()));
        }

        if(algo_switch == "end_date"){
            if(Date.parse(end_date.val()) < Date.parse(start_date.val())){
               end_date.val(start_date.val());
            }

            days.val(getDays(start_date.val(), end_date.val()));
        }
    }

    function getDays(start_date, end_date) {
        if(Date.parse(start_date) > Date.parse(end_date)){
           end_date = start_date;
        }

        var days = 0;
        while(start_date != end_date){
            start_date = new Date(start_date);
            start_date.setDate(start_date.getDate() + 1);
            start_date = formattedDate(start_date);
            if($.inArray(start_date, holidays) == -1) {
                days++;
            }
        }

        if(start_date == end_date && ($.inArray(start_date, holidays) == -1) && days == 0){
            return 1;
        }

        return days+1;
    }

    function getEndDate(days, date) {
        var day_count = 1;
        while(day_count < days){
            date = new Date(date);
            date.setDate(date.getDate() + 1);
            date = formattedDate(date);
            if($.inArray(date, holidays) == -1) {
                day_count++;
            }
        }

        return date;
    }

    function formattedDate(date) {
        const months = ["01", "02", "03", "04", "05", "06", "07", "08", "09", "10", "11", "12"];
        const days = ["00", "01", "02", "03", "04", "05", "06", "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18", "19", "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31"];
        var m = months[date.getMonth()];
        var d = days[date.getDate()];
        var y = date.getFullYear();
        return y+"-"+m+"-"+d;
    }

    $(document).on('select2:open', function(e) {
      document.querySelector(`[aria-controls="select2-${e.target.id}-results"]`).focus();
    });
</script>