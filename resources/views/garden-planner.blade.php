@extends('layouts.app')

@section('title', 'Garden Planner')
@section('content')
<div class="container">
    <h1 class="display-5 fw-bold text-success mb-4">
        <i class="bi bi-grid"></i> My Garden Planner
    </h1>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    Garden Layout
                </div>
                <div class="card-body">
                    <div class="garden-layout border rounded p-4 text-center">
                        <div class="row mb-3">
                            <div class="col p-3 bg-light border rounded m-2 position-relative">
                                <span class="badge bg-success position-absolute top-0 start-0">Tomato</span>
                            </div>
                            <div class="col p-3 bg-light border rounded m-2 position-relative">
                                <span class="badge bg-info position-absolute top-0 start-0">Lettuce</span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col p-3 bg-light border rounded m-2 position-relative">
                                <span class="badge bg-warning position-absolute top-0 start-0">Carrots</span>
                            </div>
                            <div class="col p-3 bg-light border rounded m-2 position-relative">
                                <span class="badge bg-danger position-absolute top-0 start-0">Peppers</span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col p-3 bg-light border rounded m-2 position-relative">
                                <span class="badge bg-primary position-absolute top-0 start-0">Herbs</span>
                            </div>
                            <div class="col p-3 bg-light border rounded m-2 position-relative">
                                <span class="badge bg-secondary position-absolute top-0 start-0">Empty</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    Planting Calendar
                </div>
                <div class="card-body">
                    <div id="planting-calendar">
                        <div class="text-center mb-3">
                            <h5>June 2023</h5>
                        </div>
                        <table class="table table-bordered">
                            <tr>
                                <th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th><th>Sun</th>
                            </tr>
                            <tr>
                                <td></td><td></td><td></td><td>1</td><td>2</td><td>3</td><td>4</td>
                            </tr>
                            <tr>
                                <td>5</td><td>6</td><td>7</td><td>8</td><td>9</td><td class="bg-success text-white">10</td><td>11</td>
                            </tr>
                            <tr>
                                <td>12</td><td>13</td><td>14</td><td>15</td><td>16</td><td>17</td><td>18</td>
                            </tr>
                            <tr>
                                <td>19</td><td>20</td><td>21</td><td>22</td><td>23</td><td>24</td><td>25</td>
                            </tr>
                            <tr>
                                <td>26</td><td>27</td><td>28</td><td>29</td><td>30</td><td></td><td></td>
                            </tr>
                        </table>
                        <div class="mt-3">
                            <span class="badge bg-success p-2">Planting Days</span>
                            <span class="badge bg-warning p-2">Harvest Days</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-success text-white">
                    Quick Actions
                </div>
                <div class="card-body">
                    <button class="btn btn-success w-100 mb-2">
                        <i class="bi bi-plus-circle"></i> Add New Plant
                    </button>
                    <button class="btn btn-outline-success w-100 mb-2">
                        <i class="bi bi-calendar-plus"></i> Schedule Task
                    </button>
                    <button class="btn btn-outline-success w-100">
                        <i class="bi bi-journal"></i> Add Garden Notes
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
