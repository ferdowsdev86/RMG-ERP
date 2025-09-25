<template>
    <div>
        <table class="table table-striped table-sm production-dashboard-table-responsive table-bordered w-100 mb-1">
            <thead>
                <tr class="bg-primary">
                    <th class="text-center bg-custom text-white">Unit</th>
                    <th class="empty-cell"
                            width="1%"
                        ></th>
                    <th nowrap :colspan="$parent.orderDataKeys[month].length+1" class="text-center bg-custom text-white" v-for="month in $parent.months" :key="month">{{ $parent.formatMonth(month) }}</th>
                </tr>
                <tr>
                    <th>Buyer ID <i class="las la-arrow-right"></i></th>
                    <th>&nbsp;</th>
                    <template v-for="month in $parent.months">
                        <th class="text-center" v-for="buyer in $parent.orderDataKeys[month]">{{ buyer }}</th>
                        <th class="text-center" v-if="$parent.orderDataKeys[month].length > 0">Total</th>
                        <th v-else class="text-center">-</th>
                    </template>
                </tr>
            </thead>
            <tbody>
                <!-- Unit rows -->
                <tr v-for="(buyerData, uId) in $parent.orderData" :key="uId">
                    <!-- Unit name -->
                    <td :style="$parent.getUnitName(uId) == 'TBA' ? 'background-color: #fbdddd; font-weight: 700;' : ''">{{ $parent.getUnitName(uId) }}</td>
                    <td class="empty-cell"></td>

                    <!-- For each month -->
                    <template v-for="month in $parent.months">
                        <!-- For each buyer under that month -->
                        <td :style="$parent.getUnitName(uId) == 'TBA' ? 'background-color: #fbdddd; font-weight: 700; cursor: pointer;' : 'cursor: pointer;'" v-for="buyer in $parent.orderDataKeys[month]" :key="month + '-' + buyer"
                            :class="['text-center']">
                            <a :href="url+'/os/orders/create?buyer='+buyer+'&month_year='+month" target="_blank" v-if="$parent.getUnitName(uId) == 'TBA'" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Click for allocation" class="text-primary">
                                <!-- {{ $parent.formatCell($parent.getBuyerQty(buyerData[month].buyer, buyer)) }} -->
                                {{ buyerData?.[month]?.buyer?.[buyer]?.qty || '-' }}
                            </a>
                            <a v-else @click="$parent.getDetails(uId, month, buyer)" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Click for details" class="text-primary"
                            :class="buyerData?.[month]?.buyer?.[buyer]?.status == true?'text-danger fwb':''"
                            >
                                <!-- {{ $parent.formatCell($parent.getBuyerQty(buyerData[month].buyer, buyer)) }} -->
                                {{ buyerData?.[month]?.buyer?.[buyer]?.qty || '-' }}
                            </a>
                        </td>
                        <td @click="$parent.getDetails(uId, month, null)" v-if="$parent.orderDataKeys[month].length > 0" :style="$parent.getUnitName(uId) == 'TBA' ? 'background-color: #fbdddd; font-weight: 700; cursor: pointer;' : 'background-color: #fce1d1; font-weight: 700; cursor: pointer;'" class="text-center">{{ $parent.formatCell(buyerData[month].total) }}</td>
                        <td v-else class="text-center">-</td>
                    </template>
                </tr>

                <!-- Totals row (per buyer column) -->
                <tr class="total-row table-active">
                    <td><strong>Total</strong></td>
                    <td class="empty-cell"></td>

                    <template v-for="month in $parent.months">
                        <td style="cursor: pointer;" @click="$parent.getDetails(null, month, buyer)" v-for="buyer in $parent.orderDataKeys[month]" :key="'total-' + month + '-' + buyer" class="text-center">
                            <strong>{{ $parent.getTotalForBuyerMonth(month, buyer) }}</strong>
                        </td>
                        <td style="cursor: pointer;" @click="$parent.getDetails(null, month, null)" v-if="$parent.orderDataKeys[month].length > 0" class="text-center"><strong>{{ $parent.getMonthUnitTotal(month) }}</strong></td>
                        <td v-else class="text-center">-</td>
                    </template>
                </tr>

                <!-- Month totals row (sum of all buyers per month) -->
                <tr class="total-row table-active">
                    <td style="background-color: #9dd3da;"><strong>Month Total</strong></td>
                    <td class="empty-cell"></td>

                    <template v-for="month in $parent.months">
                    <td @click="$parent.getDetails(null, month, null)" style="background-color: #9dd3da; cursor: pointer;" :colspan="$parent.orderDataKeys[month].length + 1" class="text-center">
                        <strong>{{ $parent.getMonthTotal(month) }}</strong>
                    </td>
                    </template>
                </tr>
            </tbody>
            
        </table>
    </div>
</template>

<script>
    export default {
        name: "OsNTbaOrder",
        // props: ['orderDataKeys', 'months', 'orderData'],
        data() {
            return {
                url: window.location.origin,
            };
        },
        // methods: {

        // }
    }
</script>

<style scoped>
    .empty-cell {
        border: none;
        background: white;
        padding: 5px;
    }
</style>