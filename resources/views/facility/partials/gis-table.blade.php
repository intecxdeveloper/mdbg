<section class="gis-angular-table-panel">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="gis-search-box">
            <input id="assetSearch" type="search" placeholder="Carian">

            <button id="clearSearchButton" type="button" aria-label="Kosongkan carian">
                <i data-lucide="x"></i>
            </button>
        </div>

        <button
            id="addAssetBtn"
            type="button"
            class="gis-add-asset-button group inline-flex h-12 items-center justify-center gap-2 rounded-lg
            px-5 text-white font-semibold
            transition-all duration-200">
            <span>Tambah</span>
            <i data-lucide="plus-circle" class="h-5 w-5"></i>
        </button>
    </div>

    <div class="mt-7 overflow-x-auto">
        <table class="gis-angular-table">
            <thead>
                <tr>
                    <th>
                        <button type="button" data-sort-key="name">Nama <i data-lucide="list-filter"></i></button>
                    </th>
                    <th>
                        <button type="button" data-sort-key="type">Jenis <i data-lucide="list-filter"></i></button>
                    </th>
                    <th>
                        <button type="button" data-sort-key="taman">Taman <i data-lucide="list-filter"></i></button>
                    </th>
                    <th>
                        <button type="button" data-sort-key="lat">Latitud <i data-lucide="list-filter"></i></button>
                    </th>
                    <th>
                        <button type="button" data-sort-key="lng">Longitud <i data-lucide="list-filter"></i></button>
                    </th>
                    <th>Tindakan</th>
                </tr>
            </thead>

            <tbody id="assetTableBody"></tbody>
        </table>
    </div>

    <div class="gis-angular-pagination">
        <label>
            Item sehalaman:
            <select id="itemsPerPageSelect">
                <option value="5">5</option>
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
            </select>
        </label>

        <span id="assetResultText">0 - 0 daripada 0</span>

        <button id="previousPageButton" type="button" aria-label="Halaman sebelumnya">
            <i data-lucide="chevron-left"></i>
        </button>

        <button id="nextPageButton" type="button" aria-label="Halaman seterusnya">
            <i data-lucide="chevron-right"></i>
        </button>
    </div>
</section>
