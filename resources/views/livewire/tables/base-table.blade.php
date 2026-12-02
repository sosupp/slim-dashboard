
<div key="{{str()->random(20)}}" x-data="{
        sidePanel: $wire.entangle('hasSidePanel'),
        sidePanelTitle: $wire.entangle('generalPanelTitle'),
        panelAsModal: false,
        subnav: $wire.entangle('subnav').live,
        useComponent: false,
        componentName: '',
        selectFilterLabel: $wire.entangle('selectFilterLabel'),
        dateLabel: $wire.entangle('dateLabel'),
        mobileDateLabel: $wire.entangle('mobileDateLabel'),
        searchFilters: false,
        imagePreview: null,
        imgsrc: null,
        imagePath: null,
        tableSidePanel: false,
        selectedMoreId: null,
        moreData: {},
        moreKeys: [],
        hasCustomDate: false,
        dateGroups: {},
        latestDate: @js($this->latestGroupedDate()),
        groupDates: @js($this->groupedTableRecords()->keys()->values()),

        isDateOpen(date) {
            return this.dateGroups[date] ??
                date === this.latestDate;
        },

        toggleDate(date) {
            this.dateGroups[date] = !this.isDateOpen(date);
        },

        expandAllDates() {
            document.querySelectorAll('[data-date-group]')
                .forEach(el => {
                    this.dateGroups[el.dataset.dateGroup] = true;
                });
        },

        collapseAllDates() {
            this.dateGroups = {};
        },
        subActive(key){
            this.subnav = key
        },
        toggleSidePanel(component = '', title = '', record = null, asModal = false){
            console.log(component, 'panrel table')
            this.sidePanelTitle = title
            this.sidePanel = !this.sidePanel

            if(component !== ''){
                if(asModal){
                    this.panelAsModal = true;
                }

                this.useComponent = true
                this.componentName = component
                this.$wire.setSidePanelComponent(component)

            }else {
                this.useComponent = false
                $wire.clearSidePanelComponent()
            }

            if(record !== null){
                $wire.sidePanelModel(record)
                $wire.resolvePanelModel(record)
            }
        },
        closePanel(){
            this.sidePanel = !this.sidePanel
            $dispatch('closesidepanel')
        },
        withModal(data = {}){
            $dispatch('globalmodal', data)
        },
        setMoreCols(){
            $wire.useMoreCols().then(result => {
                if(result) {
                    this.moreKeys = result;
                }
            })

        },
        toggleTableSidePanel(data = null, title = null){
            console.log('be');
            this.tableSidePanel = !this.tableSidePanel;
            this.sidePanelTitle = title;
            this.moreData = data;
            this.selectedMoreId = data.id;
            $wire.resolveMobileRecord(data.id).then(result => {
                console.log(data.id)
                if(result) {
                    console.log('res')
                }
            })
        },
        getRecords(placeholder = '-'){
            const data = this.moreData;
            const cols = this.moreKeys;

            const getValue = (obj, path) => {
                return path.split('.').reduce((acc, key) => {
                    return acc && acc[key] !== undefined ? acc[key] : undefined;
                }, obj);
            };

            return cols.map(colObj => {
                const value = getValue(data, colObj.col);
                return {
                    label: colObj.label,
                    value: value !== undefined && value !== null ? value : placeholder
                };
            });
        }
    }" x-init="imagePreview = '{{asset($previewImagePath)}}';setMoreCols()"
        x-on:opensidepanel.window="toggleSidePanel(
            $event.detail.componentName, $event.detail.title, $event.detail.record,
            $event.detail.asModal
        )">

    <div wire:loading.delay.longest class="progress-loader-wrapper">
        <div class="progress-loader"></div>
    </div>

    @persist('pagesubnavs')
        @if (!empty($this->pageSubNavs))
        <div class="page-sub-navs">
            @forelse ($this->pageSubNavs as $item)
            <a href="{{!empty($item['url']) ? $item['url'] : '#'}}"
                wire:navigate
                class="page-sub-nav-item dmode-element-bg"
                :class="subnav == '{{$item['key']}}' ? 'dark-active-bottom' : ''"
                x-on:click="subActive('{{$item['key']}}')"
                :key="'{{$item['key']}}'"
                >{{$item['name']}}</a>
            @empty
                No nav items
            @endforelse
        </div>
        @endif
    @endpersist()

    <div class="composite-page-data">
        {{$this->compositePage()}}
    </div>

    {{$this->viewBeforeTable()}}

    @if ($this->allScreenCardListing())
        @include('slim-dashboard::includes.table.card-listing')
        @if ($this->useSideModal())
            @include('slim-dashboard::includes.table.side-panel')
        @endif
    @else
        @if ($this->hasCardListing())
            <div class="for-mobile">
                @include('slim-dashboard::includes.table.card-listing')

                @if ($this->useSideModal())
                    @include('slim-dashboard::includes.table.side-panel')
                @endif
            </div>
        @endif

        <div class="page-grid-layout {{$this->hasCardListing() ? 'for-desktop' : ''}}">
            @if (!empty($this->pageSideData()))
            <div class="page-side-data" :class="darkmode ? 'use-dark-theme card-wrapper' : ''">
                {{$this->pageSideData()}}
            </div>
            @endif

            <div class="page-table-section" :class="darkmode ? 'use-dark-theme card-wrapper' : '{{$this->tableWrapperCss}}'">
                @if ($this->showTableCta())
                <div class="table-cta-wrapper {{$this->tableHeadingCss}}">
                    @if (!empty($this->tableHeading()))
                    <div class="table-heading">{!! $this->tableHeading() !!}</div>
                    @endif

                    <div class="search-input-and-results" x-data="{openResults: true}">
                        @include('slim-dashboard::includes.platform.search-input')

                        <template x-if="searchFilters">
                            <span>Searching:
                                <small class="active-pill" x-text="selectFilterLabel">all branches</small>
                                <small class="active-pill" x-text="dateLabel"></small>
                            </span>
                        </template>

                        @if ($this->hasSearchResultDropdown)
                        <div x-show="openResults" @click.outside="openResults=!openResults">
                            @if (!empty($this->search))
                                @includeIf($this->searchResultDropdownView)
                            @endif
                        </div>
                        @endif
                    </div>


                    @include('slim-dashboard::includes.table.page-cta')

                </div>
                @endif

                @if ($this->useSideModal())
                @include('slim-dashboard::includes.table.side-panel')
                @endif

                @if ($this->showPaginationFilter())
                <div class="custom-pagination-wrapper">
                    @if ($this->showPagination())
                    <div class="record-count">
                        @if ($this->withDesktop)
                        <span class="pull-remote-trigger" style="color: green;cursor: pointer;">
                            <i class="fa-solid fa-circle-down"></i>
                        </span>
                        @endif

                        @if ($this->totalRecordCount)
                            <span class="total-record-count">
                                ({{$this->totalRecordCount}}) records
                            </span>
                        @endif
                    </div>
                    @endif

                    <div class="filters-and-pagination">
                        @if($this->showTableFilters())
                        @include('slim-dashboard::includes.table.table-filters')
                        @endif

                        @if ($this->showPaginationNavs())
                        @include('slim-dashboard::includes.table.table-navs')
                        @endif
                    </div>

                </div>
                @endif

                @if ($this->showInlineTableStatistics)
                @include('slim-dashboard::includes.table.table-inline-statistics')
                @endif


                @if($this->useCustomTableView())
                    {{ $this->useCustomTableView() }}
                @else
                    {{-- @include('slim-dashboard::includes.table.table-to-cards') --}}
                    @include('slim-dashboard::includes.table.standard')
                @endif


            </div>
        </div>
    @endif

    <div x-cloak x-show="tableSidePanel">
        <div class="side-modal-overlay" x-on:click="tableSidePanel=false"></div>
        <div class="table-form side-modal-panel">
            {{-- @includeIf($this->tableForm()) --}}
            <div class="side-modal-heading-wrapper">
                <p class="side-modal-heading" x-text="sidePanelTitle"></p>
                <span class="close-modal as-pointer" x-on:click="tableSidePanel=false">
                    <x-slim-dashboard::icons.close />
                </span>
            </div>

            <div>
                <template x-for="item in getRecords()" :key="item.label">
                    <div class="table-more-item-wrapper">
                        <div class="more-item-label" x-text="item.label"></div>
                        <div class="more-item-value" x-text="item.value"></div>
                    </div>
                </template>
            </div>

            <div class="table-more-actions">
                <p class="panel-content-heading">
                    <b>More Actions: </b>
                </p>
                @if ($this->hasActions)
                     @forelse ($this->tableActions() as $action)
                        @include('slim-dashboard::includes.table.table-actions', [
                            'screen' => 'more',
                            'record' => $this->mobileMoreRecord
                        ])
                    @empty
                    @endforelse
                @endif
            </div>
        </div>
    </div>

</div>
