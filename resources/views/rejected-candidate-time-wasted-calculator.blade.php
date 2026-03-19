{{--
  Rejected Candidate Time Wasted Calculator — fully client-side Alpine.js tool.
  No server round-trip. All computation happens in the browser.
--}}
<div
    x-data="rejectedCandidateTimeWastedCalculator()"
    x-init="init()"
    x-cloak
    class="space-y-6"
>
    {{-- Context strip --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p class="text-xs font-semibold tracking-wide text-gray-500 uppercase">Time wasted calculator</p>
            <p class="mt-1 text-sm text-gray-600">See how much time your job applications are really costing you.</p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            {{-- Period selector --}}
            <div class="inline-flex items-center gap-1 rounded-lg border border-gray-200 bg-white p-0.5 text-xs">
                <template x-for="p in periods" :key="p.value">
                    <button
                        type="button"
                        @click="setPeriod(p.value)"
                        class="px-2.5 py-1 rounded-md transition-colors"
                        :class="period === p.value ? 'bg-slate-800 text-white' : 'text-gray-600 hover:bg-gray-50'"
                        x-text="p.label"
                    ></button>
                </template>
            </div>
            {{-- Mode toggle --}}
            <div class="inline-flex items-center gap-2 rounded-full bg-amber-50 border border-amber-200 px-3 py-1.5 text-xs text-amber-900">
                <button
                    type="button"
                    @click="detailedMode = !detailedMode"
                    class="font-medium underline decoration-amber-400 underline-offset-2"
                    x-text="detailedMode ? 'Switch to quick mode' : 'Switch to detailed mode'"
                ></button>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-5 gap-6">
        {{-- LEFT: Inputs (3 cols) --}}
        <div class="lg:col-span-3 space-y-5">

            {{-- Quick mode inputs --}}
            <fieldset class="bg-white rounded-xl border border-gray-200 p-5 space-y-4">
                <legend class="text-sm font-semibold text-gray-700 px-1">Application volume</legend>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Roles applied for</label>
                        <input
                            type="number"
                            min="0"
                            step="1"
                            x-model.number="rolesApplied"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                            placeholder="e.g. 40"
                        />
                        <p class="mt-1 text-xs text-gray-400">
                            Total applications in
                            <span x-text="periodLabel"></span>.
                        </p>
                    </div>

                    {{-- Quick: single minutes input --}}
                    <div x-show="!detailedMode">
                        <label class="block text-sm font-medium text-gray-600 mb-1">Average minutes per application</label>
                        <input
                            type="number"
                            min="1"
                            step="5"
                            x-model.number="avgMinutesPerApp"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                            placeholder="e.g. 45"
                        />
                        <p class="mt-1 text-xs text-gray-400">Including research, tailoring, and submission.</p>
                    </div>
                </div>
            </fieldset>

            {{-- Detailed mode: stage-level inputs --}}
            <fieldset x-show="detailedMode" x-cloak class="bg-white rounded-xl border border-gray-200 p-5 space-y-4">
                <legend class="text-sm font-semibold text-gray-700 px-1">Time per application (by stage)</legend>
                <p class="text-xs text-gray-500 -mt-1">Minutes spent on each stage, on average. Leave at 0 if you skip a stage.</p>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    <template x-for="stage in stages" :key="stage.key">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1" x-text="stage.label"></label>
                            <input
                                type="number"
                                min="0"
                                step="5"
                                x-model.number="stageMinutes[stage.key]"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                            />
                            <p class="mt-1 text-xs text-gray-400" x-text="stage.hint"></p>
                        </div>
                    </template>
                </div>

                <div class="flex items-center gap-2 pt-2 border-t border-dashed border-gray-200">
                    <span class="text-sm text-gray-600">Total per application:</span>
                    <span class="text-sm font-semibold text-gray-900" x-text="totalStageMinutes + ' minutes'"></span>
                </div>
            </fieldset>

            {{-- Rejection / response rate --}}
            <fieldset class="bg-white rounded-xl border border-gray-200 p-5 space-y-4">
                <legend class="text-sm font-semibold text-gray-700 px-1">Rejection &amp; ghosting rate</legend>

                <div class="flex items-center gap-1 mb-2 text-xs">
                    <button
                        type="button"
                        @click="rateInputMode = 'percentage'"
                        class="px-2.5 py-1 rounded-full border transition-colors"
                        :class="rateInputMode === 'percentage' ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-gray-600 border-gray-300 hover:bg-gray-50'"
                    >Enter as percentage</button>
                    <button
                        type="button"
                        @click="rateInputMode = 'ratio'"
                        class="px-2.5 py-1 rounded-full border transition-colors"
                        :class="rateInputMode === 'ratio' ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-gray-600 border-gray-300 hover:bg-gray-50'"
                    >Enter replies received</button>
                </div>

                <div x-show="rateInputMode === 'percentage'">
                    <label class="block text-sm font-medium text-gray-600 mb-1">Rejection / ghosting rate (%)</label>
                    <div class="flex items-center gap-3">
                        <input
                            type="range"
                            min="0"
                            max="100"
                            step="1"
                            x-model.number="rejectionRate"
                            class="flex-1 h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-primary-600"
                        />
                        <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden w-20">
                            <input
                                type="number"
                                min="0"
                                max="100"
                                step="1"
                                x-model.number="rejectionRate"
                                class="w-full border-0 px-2 py-2 text-sm text-right focus:ring-0"
                            />
                            <span class="pr-2 text-sm text-gray-500">%</span>
                        </div>
                    </div>
                    <p class="mt-1 text-xs text-gray-400">Applications that led to a rejection or no response at all.</p>
                </div>

                <div x-show="rateInputMode === 'ratio'" x-cloak>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Replies received (out of total applications)</label>
                    <div class="flex items-center gap-2">
                        <input
                            type="number"
                            min="0"
                            :max="rolesApplied"
                            step="1"
                            x-model.number="repliesReceived"
                            class="w-28 border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                            placeholder="e.g. 5"
                        />
                        <span class="text-sm text-gray-500">out of</span>
                        <span class="text-sm font-medium text-gray-700" x-text="rolesApplied"></span>
                        <span class="text-sm text-gray-500">applications</span>
                    </div>
                    <p class="mt-1 text-xs text-gray-400">
                        Auto-calculated rejection rate:
                        <span class="font-semibold text-gray-700" x-text="computedRejectionRate + '%'"></span>
                    </p>
                </div>
            </fieldset>

            {{-- Opportunity cost (optional) --}}
            <fieldset class="bg-white rounded-xl border border-gray-200 p-5 space-y-4">
                <legend class="text-sm font-semibold text-gray-700 px-1">Opportunity cost (optional)</legend>

                <div class="flex items-center gap-3 mb-2">
                    <button
                        type="button"
                        role="switch"
                        :aria-checked="showOpportunityCost"
                        @click="showOpportunityCost = !showOpportunityCost"
                        class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors"
                        :class="showOpportunityCost ? 'bg-emerald-500' : 'bg-gray-300'"
                    >
                        <span
                            class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow transition"
                            :class="showOpportunityCost ? 'translate-x-4' : 'translate-x-0'"
                        ></span>
                    </button>
                    <span class="text-sm text-gray-700">Estimate money equivalent</span>
                </div>

                <div x-show="showOpportunityCost" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Your hourly value</label>
                        <div class="flex rounded-lg border border-gray-300 overflow-hidden focus-within:ring-2 focus-within:ring-primary-500">
                            <select
                                x-model="currency"
                                class="border-0 border-r border-gray-200 bg-gray-50 pl-3 pr-8 py-2.5 text-sm text-gray-700 focus:ring-0 appearance-none bg-no-repeat bg-[length:0.75rem_0.75rem] bg-[right_0.4rem_center]"
                                style="background-image: url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E&quot;);"
                            >
                                <option value="GBP">&pound; GBP</option>
                                <option value="USD">$ USD</option>
                                <option value="EUR">&euro; EUR</option>
                            </select>
                            <input
                                type="number"
                                min="0"
                                step="5"
                                x-model.number="hourlyValue"
                                class="block w-full border-0 px-3 py-2.5 text-sm focus:ring-0"
                                placeholder="e.g. 25"
                            />
                        </div>
                        <p class="mt-1 text-xs text-gray-400">Freelance rate, tutoring rate, or what you think your time is worth.</p>
                    </div>
                </div>
            </fieldset>

            {{-- Conversion funnel (optional) --}}
            <fieldset class="bg-white rounded-xl border border-gray-200 p-5 space-y-4">
                <legend class="text-sm font-semibold text-gray-700 px-1">Conversion funnel (optional)</legend>

                <div class="flex items-center gap-3 mb-2">
                    <button
                        type="button"
                        role="switch"
                        :aria-checked="showFunnel"
                        @click="showFunnel = !showFunnel"
                        class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors"
                        :class="showFunnel ? 'bg-emerald-500' : 'bg-gray-300'"
                    >
                        <span
                            class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow transition"
                            :class="showFunnel ? 'translate-x-4' : 'translate-x-0'"
                        ></span>
                    </button>
                    <span class="text-sm text-gray-700">Track interview &amp; offer rates</span>
                </div>

                <div x-show="showFunnel" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Interviews received</label>
                        <input
                            type="number"
                            min="0"
                            step="1"
                            x-model.number="interviewsReceived"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                            placeholder="e.g. 5"
                        />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Offers received</label>
                        <input
                            type="number"
                            min="0"
                            step="1"
                            x-model.number="offersReceived"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                            placeholder="e.g. 1"
                        />
                    </div>
                </div>
            </fieldset>
        </div>

        {{-- RIGHT: Results (2 cols) --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Headline result card --}}
            <div class="bg-slate-950 text-slate-50 rounded-2xl relative overflow-hidden">
                <div class="absolute inset-0 opacity-70 pointer-events-none"
                     style="background-image: radial-gradient(circle at 0% 0%, rgba(239,68,68,.12), transparent 55%), radial-gradient(circle at 100% 100%, rgba(107,114,128,.35), transparent 55%);">
                </div>
                <div class="relative p-5 sm:p-6 space-y-3">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Estimated time lost</p>
                    <p class="text-2xl sm:text-3xl font-semibold tracking-tight" x-text="headlineText"></p>
                    <p class="text-sm text-slate-300" x-text="headlineSubtext"></p>

                    <template x-if="showOpportunityCost && hourlyValue > 0">
                        <div class="pt-3 border-t border-slate-700/60">
                            <p class="text-xs uppercase tracking-[0.2em] text-slate-400 mb-1">Opportunity cost</p>
                            <p class="text-xl font-semibold text-amber-400" x-text="opportunityCostLabel"></p>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Breakdown cards --}}
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-white rounded-xl border border-gray-200 p-4">
                    <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Total effort</p>
                    <p class="text-lg font-bold text-gray-900 tabular-nums" x-text="fmt(totalHours) + ' hrs'"></p>
                    <p class="text-xs text-gray-400 mt-1" x-text="fmt(totalWorkdays) + ' workdays'"></p>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-4">
                    <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Lost effort</p>
                    <p class="text-lg font-bold text-red-600 tabular-nums" x-text="fmt(lostHours) + ' hrs'"></p>
                    <p class="text-xs text-gray-400 mt-1" x-text="fmt(lostWorkdays) + ' workdays'"></p>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-4">
                    <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Weekly load</p>
                    <p class="text-lg font-bold text-gray-900 tabular-nums" x-text="fmt(hoursPerWeek) + ' hrs/wk'"></p>
                    <p class="text-xs text-gray-400 mt-1" x-text="eveningsPerWeek"></p>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-4" x-show="detailedMode && biggestTimeSinkLabel">
                    <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Biggest time sink</p>
                    <p class="text-lg font-bold text-gray-900" x-text="biggestTimeSinkLabel"></p>
                    <p class="text-xs text-gray-400 mt-1" x-text="biggestTimeSinkMinutes + ' min/app'"></p>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-4" x-show="!detailedMode || !biggestTimeSinkLabel">
                    <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Per application</p>
                    <p class="text-lg font-bold text-gray-900 tabular-nums" x-text="effectiveMinutesPerApp + ' min'"></p>
                    <p class="text-xs text-gray-400 mt-1">avg. time per application</p>
                </div>
            </div>

            {{-- Conversion funnel mini-metrics --}}
            <div x-show="showFunnel" x-cloak class="bg-white rounded-xl border border-gray-200 p-4 space-y-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Conversion funnel</p>
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Apply &rarr; Interview</span>
                        <span class="font-semibold text-gray-900" x-text="applyToInterviewRate"></span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="bg-primary-500 h-2 rounded-full transition-all" :style="'width:' + applyToInterviewPct + '%'"></div>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Interview &rarr; Offer</span>
                        <span class="font-semibold text-gray-900" x-text="interviewToOfferRate"></span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="bg-emerald-500 h-2 rounded-full transition-all" :style="'width:' + interviewToOfferPct + '%'"></div>
                    </div>
                </div>
            </div>

            {{-- What-if scenarios --}}
            <div class="bg-white rounded-xl border border-gray-200 p-5 space-y-4">
                <p class="text-sm font-semibold text-gray-700">What-if scenarios</p>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="text-sm text-gray-600">If rejection rate was</label>
                        <span class="text-sm font-semibold text-gray-900" x-text="whatIfRejectionRate + '%'"></span>
                    </div>
                    <input
                        type="range"
                        min="0"
                        max="100"
                        step="1"
                        x-model.number="whatIfRejectionRate"
                        class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-primary-600"
                    />
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="text-sm text-gray-600">If minutes/app was</label>
                        <span class="text-sm font-semibold text-gray-900" x-text="whatIfMinutesPerApp + ' min'"></span>
                    </div>
                    <input
                        type="range"
                        min="5"
                        :max="Math.max(effectiveMinutesPerApp * 2, 120)"
                        step="5"
                        x-model.number="whatIfMinutesPerApp"
                        class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-primary-600"
                    />
                </div>

                <div class="rounded-xl p-3 text-sm"
                     :class="whatIfHoursSaved > 0 ? 'bg-emerald-50 border border-emerald-200 text-emerald-800' : 'bg-gray-50 border border-gray-200 text-gray-600'">
                    <template x-if="whatIfHoursSaved > 0">
                        <p>
                            You'd save
                            <span class="font-bold" x-text="fmt(whatIfHoursSaved) + ' hours'"></span>
                            (<span x-text="fmt(whatIfHoursSaved / 8) + ' workdays'"></span>)
                            with these changes.
                        </p>
                    </template>
                    <template x-if="whatIfHoursSaved <= 0">
                        <p>Adjust the sliders above to see potential time savings.</p>
                    </template>
                </div>
            </div>

            {{-- Share --}}
            <div class="bg-gray-50 rounded-xl border border-gray-200 overflow-hidden">
                <button
                    type="button"
                    @click="shareOpen = !shareOpen"
                    class="w-full px-5 py-4 flex items-center justify-between text-left"
                >
                    <span class="text-sm font-semibold text-gray-700">Share your results</span>
                    <span class="text-xs text-gray-500" x-text="shareOpen ? 'Hide' : 'Show'"></span>
                </button>
                <div x-show="shareOpen" x-cloak class="px-5 pb-5 space-y-3">
                    <div class="relative">
                        <pre class="bg-white border border-gray-200 rounded-lg p-4 text-xs text-gray-700 whitespace-pre-wrap overflow-x-auto" x-text="shareText()"></pre>
                        <button
                            type="button"
                            @click="copyShare()"
                            class="absolute top-2 right-2 px-3 py-1.5 bg-primary-600 text-white text-xs font-medium rounded-lg hover:bg-primary-700 transition-colors"
                            x-text="copied ? 'Copied!' : 'Copy'"
                        ></button>
                    </div>
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="copyUrl()"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-300 text-xs text-gray-700 hover:bg-gray-50 transition-colors"
                            x-text="copiedUrl ? 'Link copied!' : 'Copy shareable link'"
                        ></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Actionable tips --}}
    <div class="rounded-xl p-4 text-sm border" :class="tipClass">
        <p class="font-semibold mb-1" x-text="tipTitle"></p>
        <p x-text="tipBody"></p>
    </div>

    {{-- Disclaimer --}}
    <div class="text-center text-xs text-gray-400 py-2">
        This is an estimate to help you reflect on your job search — not a judgement. Everyone's situation is different.
    </div>
</div>

@push('scripts')
<script>
function rejectedCandidateTimeWastedCalculator() {
    return {
        // Inputs
        rolesApplied: 40,
        avgMinutesPerApp: 45,
        rejectionRate: 85,
        detailedMode: false,
        rateInputMode: 'percentage',
        repliesReceived: 6,

        // Stage minutes (detailed mode)
        stageMinutes: {
            cv: 15,
            cover: 10,
            form: 10,
            assessment: 5,
            followup: 5,
        },

        stages: [
            { key: 'cv', label: 'CV tailoring', hint: 'Editing CV for the role.' },
            { key: 'cover', label: 'Cover letter', hint: 'Writing or adapting.' },
            { key: 'form', label: 'Form filling', hint: 'Portal fields, uploads.' },
            { key: 'assessment', label: 'Assessments', hint: 'Tests, tasks, videos.' },
            { key: 'followup', label: 'Follow-up / admin', hint: 'Emails, tracking, chasing.' },
        ],

        // Period
        period: 30,
        periods: [
            { value: 30, label: '30 days' },
            { value: 60, label: '60 days' },
            { value: 90, label: '90 days' },
            { value: 0, label: 'Custom' },
        ],
        customDays: 30,

        // Opportunity cost
        showOpportunityCost: false,
        currency: 'GBP',
        hourlyValue: 25,

        // Funnel
        showFunnel: false,
        interviewsReceived: 5,
        offersReceived: 1,

        // What-if
        whatIfRejectionRate: 70,
        whatIfMinutesPerApp: 30,

        // UI
        shareOpen: false,
        copied: false,
        copiedUrl: false,
        _syncTimer: null,

        init() {
            this.applyFromUrl();
            this.setupUrlSync();
        },

        // -- Period --
        setPeriod(v) {
            this.period = v;
            if (v > 0) this.customDays = v;
        },

        get periodDays() {
            return this.period > 0 ? this.period : Math.max(1, this.safeInt(this.customDays, 30));
        },

        get periodLabel() {
            if (this.period > 0) return 'the last ' + this.period + ' days';
            return this.customDays + ' days';
        },

        get periodWeeks() {
            return this.periodDays / 7;
        },

        // -- Minutes per app --
        get totalStageMinutes() {
            return Object.values(this.stageMinutes).reduce((a, b) => a + (Number(b) || 0), 0);
        },

        get effectiveMinutesPerApp() {
            if (this.detailedMode) return this.totalStageMinutes;
            return this.safeNum(this.avgMinutesPerApp, 0);
        },

        // -- Rejection rate --
        get computedRejectionRate() {
            if (this.rateInputMode === 'ratio') {
                const apps = this.safeInt(this.rolesApplied, 0);
                if (apps === 0) return 100;
                const replies = Math.min(this.safeInt(this.repliesReceived, 0), apps);
                return Math.round(((apps - replies) / apps) * 100);
            }
            return this.safeNum(this.rejectionRate, 85);
        },

        get effectiveRejectionRate() {
            if (this.rateInputMode === 'ratio') return this.computedRejectionRate;
            return this.safeNum(this.rejectionRate, 85);
        },

        // -- Core calculations --
        get totalMinutes() {
            return this.safeInt(this.rolesApplied, 0) * this.effectiveMinutesPerApp;
        },

        get totalHours() {
            return this.totalMinutes / 60;
        },

        get totalWorkdays() {
            return this.totalHours / 8;
        },

        get lostMinutes() {
            return this.totalMinutes * (this.effectiveRejectionRate / 100);
        },

        get lostHours() {
            return this.lostMinutes / 60;
        },

        get lostWorkdays() {
            return this.lostHours / 8;
        },

        get hoursPerWeek() {
            if (this.periodWeeks <= 0) return 0;
            return this.totalHours / this.periodWeeks;
        },

        get eveningsPerWeek() {
            const hrs = this.hoursPerWeek;
            if (hrs <= 0) return 'No evenings spent';
            const evenings = hrs / 2.5;
            if (evenings < 1) return 'Less than 1 evening/week';
            return '~' + Math.round(evenings) + ' evening' + (Math.round(evenings) !== 1 ? 's' : '') + '/week (at 2.5 hrs each)';
        },

        // -- Biggest time sink (detailed mode) --
        get biggestTimeSinkLabel() {
            if (!this.detailedMode) return '';
            let max = 0, label = '';
            for (const stage of this.stages) {
                const v = Number(this.stageMinutes[stage.key]) || 0;
                if (v > max) { max = v; label = stage.label; }
            }
            return max > 0 ? label : '';
        },

        get biggestTimeSinkMinutes() {
            if (!this.detailedMode) return 0;
            return Math.max(...this.stages.map(s => Number(this.stageMinutes[s.key]) || 0));
        },

        // -- Opportunity cost --
        get opportunityCostValue() {
            return this.lostHours * this.safeNum(this.hourlyValue, 0);
        },

        get opportunityCostLabel() {
            if (this.hourlyValue <= 0) return '';
            return this.fmtMoney(this.opportunityCostValue) + ' worth of time';
        },

        // -- Funnel --
        get applyToInterviewPct() {
            const apps = this.safeInt(this.rolesApplied, 0);
            if (apps === 0) return 0;
            return Math.min(100, Math.round((this.safeInt(this.interviewsReceived, 0) / apps) * 100));
        },

        get applyToInterviewRate() {
            return this.applyToInterviewPct + '%';
        },

        get interviewToOfferPct() {
            const interviews = this.safeInt(this.interviewsReceived, 0);
            if (interviews === 0) return 0;
            return Math.min(100, Math.round((this.safeInt(this.offersReceived, 0) / interviews) * 100));
        },

        get interviewToOfferRate() {
            return this.interviewToOfferPct + '%';
        },

        // -- What-if --
        get whatIfLostHours() {
            const apps = this.safeInt(this.rolesApplied, 0);
            const mins = this.safeNum(this.whatIfMinutesPerApp, this.effectiveMinutesPerApp);
            const rate = this.safeNum(this.whatIfRejectionRate, this.effectiveRejectionRate);
            return (apps * mins * (rate / 100)) / 60;
        },

        get whatIfHoursSaved() {
            return Math.max(0, this.lostHours - this.whatIfLostHours);
        },

        // -- Headlines --
        get headlineText() {
            if (this.totalMinutes === 0) return 'Enter your details to see results';
            const hrs = this.lostHours;
            if (hrs < 1) return Math.round(this.lostMinutes) + ' minutes lost to applications that didn\'t progress.';
            return this.fmt(hrs) + ' hours spent on applications that didn\'t progress.';
        },

        get headlineSubtext() {
            if (this.totalMinutes === 0) return '';
            return this.safeInt(this.rolesApplied, 0) + ' applications \u00d7 ' +
                this.effectiveMinutesPerApp + ' min/app \u00d7 ' +
                this.effectiveRejectionRate + '% rejection rate over ' +
                this.periodLabel + '.';
        },

        // -- Actionable tips --
        get tipTitle() {
            const hrs = this.lostHours;
            if (hrs >= 20) return 'High time investment detected';
            if (hrs >= 8) return 'Moderate time investment';
            return 'Tip';
        },

        get tipBody() {
            const hrs = this.lostHours;
            if (hrs >= 20) return 'Consider batching similar applications, creating a master CV you adapt per role, and targeting fewer, higher-fit roles. Quality over quantity tends to improve both response rates and morale.';
            if (hrs >= 8) return 'Try templating your cover letter with swappable paragraphs and pre-filling common portal fields with a browser autofill tool. Small efficiencies compound quickly.';
            return 'Track which application channels give you the best response rate. Focusing on high-conversion sources saves more time than speeding up low-conversion ones.';
        },

        get tipClass() {
            const hrs = this.lostHours;
            if (hrs >= 20) return 'bg-red-50 border-red-200 text-red-800';
            if (hrs >= 8) return 'bg-amber-50 border-amber-200 text-amber-800';
            return 'bg-blue-50 border-blue-200 text-blue-800';
        },

        // -- Formatting --
        fmt(v) {
            const n = Number(v) || 0;
            if (n === 0) return '0';
            if (n < 10) return n.toFixed(1);
            return Math.round(n).toLocaleString();
        },

        fmtMoney(v) {
            const n = Math.round(Number(v) || 0);
            const symbols = { GBP: '\u00a3', USD: '$', EUR: '\u20ac' };
            const sym = symbols[this.currency] || this.currency;
            return sym + n.toLocaleString();
        },

        safeNum(v, fallback) {
            const n = Number(v);
            if (!isFinite(n)) return Number(fallback) || 0;
            return Math.max(0, n);
        },

        safeInt(v, fallback) {
            const n = parseInt(String(v), 10);
            if (!isFinite(n)) return parseInt(String(fallback), 10) || 0;
            return Math.max(0, n);
        },

        // -- Share --
        shareText() {
            const lines = [
                'Job Search Time Wasted (via urlcv.com/tools/rejected-candidate-time-wasted-calculator)',
                '',
                'Applications: ' + this.safeInt(this.rolesApplied, 0),
                'Avg time/app: ' + this.effectiveMinutesPerApp + ' min',
                'Rejection/ghosting rate: ' + this.effectiveRejectionRate + '%',
                'Period: ' + this.periodLabel,
                '',
                'Total effort: ' + this.fmt(this.totalHours) + ' hours (' + this.fmt(this.totalWorkdays) + ' workdays)',
                'Time lost: ' + this.fmt(this.lostHours) + ' hours (' + this.fmt(this.lostWorkdays) + ' workdays)',
                'Weekly load: ' + this.fmt(this.hoursPerWeek) + ' hrs/week',
            ];

            if (this.showOpportunityCost && this.hourlyValue > 0) {
                lines.push('Opportunity cost: ' + this.fmtMoney(this.opportunityCostValue));
            }

            if (this.showFunnel) {
                lines.push('');
                lines.push('Apply \u2192 Interview: ' + this.applyToInterviewRate);
                lines.push('Interview \u2192 Offer: ' + this.interviewToOfferRate);
            }

            lines.push('');
            lines.push('Shareable link: ' + window.location.href);

            return lines.join('\n');
        },

        copyShare() {
            navigator.clipboard.writeText(this.shareText()).then(() => {
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            });
        },

        copyUrl() {
            navigator.clipboard.writeText(window.location.href).then(() => {
                this.copiedUrl = true;
                setTimeout(() => this.copiedUrl = false, 2000);
            });
        },

        // -- URL sync --
        setupUrlSync() {
            const keys = [
                'rolesApplied', 'avgMinutesPerApp', 'rejectionRate', 'detailedMode',
                'rateInputMode', 'repliesReceived', 'period', 'customDays',
                'showOpportunityCost', 'currency', 'hourlyValue',
                'showFunnel', 'interviewsReceived', 'offersReceived',
            ];
            const stageKeys = Object.keys(this.stageMinutes);

            [...keys, ...stageKeys.map(k => 'stageMinutes.' + k)].forEach(k => {
                this.$watch(k, () => this.queueSyncUrl());
            });
        },

        queueSyncUrl() {
            if (this._syncTimer) clearTimeout(this._syncTimer);
            this._syncTimer = setTimeout(() => this.syncUrl(), 200);
        },

        syncUrl() {
            const p = new URLSearchParams();

            p.set('apps', String(this.safeInt(this.rolesApplied, 0)));
            p.set('min', String(this.safeInt(this.avgMinutesPerApp, 45)));
            p.set('rej', String(this.safeInt(this.rejectionRate, 85)));
            p.set('dm', this.detailedMode ? '1' : '0');
            p.set('rim', this.rateInputMode);
            p.set('rep', String(this.safeInt(this.repliesReceived, 0)));
            p.set('per', String(this.period));
            p.set('cd', String(this.safeInt(this.customDays, 30)));

            if (this.detailedMode) {
                for (const key of Object.keys(this.stageMinutes)) {
                    p.set('s_' + key, String(this.safeInt(this.stageMinutes[key], 0)));
                }
            }

            p.set('oc', this.showOpportunityCost ? '1' : '0');
            p.set('cur', this.currency);
            p.set('hv', String(this.safeNum(this.hourlyValue, 0)));

            p.set('fun', this.showFunnel ? '1' : '0');
            p.set('iv', String(this.safeInt(this.interviewsReceived, 0)));
            p.set('of', String(this.safeInt(this.offersReceived, 0)));

            const url = window.location.pathname + '?' + p.toString();
            window.history.replaceState(null, '', url);
        },

        applyFromUrl() {
            const p = new URLSearchParams(window.location.search);
            if (p.size === 0) return;

            if (p.has('apps')) this.rolesApplied = this.safeInt(p.get('apps'), this.rolesApplied);
            if (p.has('min')) this.avgMinutesPerApp = this.safeInt(p.get('min'), this.avgMinutesPerApp);
            if (p.has('rej')) this.rejectionRate = this.safeInt(p.get('rej'), this.rejectionRate);
            if (p.has('dm')) this.detailedMode = p.get('dm') === '1';
            if (p.has('rim')) {
                const rim = p.get('rim');
                if (['percentage', 'ratio'].includes(rim)) this.rateInputMode = rim;
            }
            if (p.has('rep')) this.repliesReceived = this.safeInt(p.get('rep'), this.repliesReceived);
            if (p.has('per')) this.period = this.safeInt(p.get('per'), this.period);
            if (p.has('cd')) this.customDays = this.safeInt(p.get('cd'), this.customDays);

            for (const key of Object.keys(this.stageMinutes)) {
                const param = 's_' + key;
                if (p.has(param)) this.stageMinutes[key] = this.safeInt(p.get(param), this.stageMinutes[key]);
            }

            if (p.has('oc')) this.showOpportunityCost = p.get('oc') === '1';
            if (p.has('cur')) {
                const cur = p.get('cur');
                if (['GBP', 'USD', 'EUR'].includes(cur)) this.currency = cur;
            }
            if (p.has('hv')) this.hourlyValue = this.safeNum(p.get('hv'), this.hourlyValue);

            if (p.has('fun')) this.showFunnel = p.get('fun') === '1';
            if (p.has('iv')) this.interviewsReceived = this.safeInt(p.get('iv'), this.interviewsReceived);
            if (p.has('of')) this.offersReceived = this.safeInt(p.get('of'), this.offersReceived);

            this.whatIfRejectionRate = Math.max(0, this.effectiveRejectionRate - 15);
            this.whatIfMinutesPerApp = Math.max(5, this.effectiveMinutesPerApp - 15);
        },
    };
}
</script>
@endpush
