<?php $this->load->view('members/dash-header') ?>
<style>
    /* Grid Layout for Seats */
    .seating-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        /* 6 columns per row */
        gap: 10px;
        justify-items: center;
        margin-top: 30px;
    }

    @media (max-width:500px) {
        :root {
            --size: 2.5rem !important;
        }
    }

    :root {
        --size: 4rem;
    }


    .seat {
        display: flex;
        justify-content: center;
        align-items: center;
        width: var(--size);
        height: var(--size);
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        border-radius: 8px;
        transition: opacity 0.3s ease;
        color: #fff;
    }

    .seat-free {
        background-color: #20c997;
    }

    .seat-mor {
        background-color: rgb(255, 174, 35);
    }

    .seat-eve {
        background-color: rgb(47, 47, 47);
    }

    .seat-occupied {
        background-color: #dc3545;
        /* Red */
        pointer-events: none;

    }

    .seat-vip {
        background-color: var(--primary);
    }

    .seat:hover {
        opacity: 0.7;
    }

    /* Container and Heading */
    .container {
        max-width: 1200px;
        margin: auto;
        text-align: center;
    }

    .legend {
        margin-top: 30px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }

    .legend-box {
        width: 30px;
        height: 30px;
        margin-right: 10px;
    }

    .btn {
        margin-top: 20px;
    }
</style>
<!--**********************************
            Content body start
        ***********************************-->
<div class="content-body ">
    <!-- row -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-9">
                <div class="bg-white p-3">
                    <h2>Seat Reservation System</h2>

                    <!-- Dynamic Seat Grid -->
                    <div class="seating-grid">
                        <?php if (count($a_desk) > 0):
                            $totalSeats = $this->session->userdata('seats');
                            function convertDeskShiftData($data, $totalDesks)
                            {
                                $deskShifts = [];
                                for ($i = 1; $i <= $totalDesks; $i++) {
                                    $deskShifts[$i] = [];
                                }

                                foreach ($data as $assignment) {
                                    if (isset($deskShifts[$assignment->s_desk])) {
                                        if (!in_array($assignment->s_shift, $deskShifts[$assignment->s_desk])) {
                                            $deskShifts[$assignment->s_desk][] = $assignment->s_shift;
                                        }
                                    }
                                }

                                return $deskShifts;
                            }
                            $convertedData = convertDeskShiftData($a_desk, $totalSeats);

                            for ($i = 1; $i <= $totalSeats; $i++) {
                                $shifts = isset($convertedData[$i]) ? $convertedData[$i] : [];

                                // Determine the class based on the shifts
                                if (empty($shifts)) {
                                    $class = 'seat-free';
                                    $shiftText = 'No Shift';
                                } elseif (in_array('morning', $shifts) && in_array('evening', $shifts)) {
                                    $class = 'seat-occupied';
                                    $shiftText = 'Morning & Evening';
                                } elseif (in_array('morning', $shifts)) {
                                    $class = 'seat-mor';
                                    $shiftText = 'Morning';
                                } elseif (in_array('evening', $shifts)) {
                                    $class = 'seat-eve';
                                    $shiftText = 'Evening';
                                } elseif (in_array('full', $shifts)) {
                                    $class = 'seat-vip';
                                    $shiftText = 'Full';
                                }

                                // Display the desk
                                echo "<div class='seat $class'> $i</div>";
                            }
                        ?>

                        <?php else: ?>
                            <p>No desks found.</p>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

            <div class="col-md-3 order-first order-md-last">
                <div class="bg-white p-3">
                    <h2>Seat Legends </h2>
                    <div class="legend">
                        <div class="legend-item">
                            <div class="legend-box seat-free"></div>
                            <span>Free Seat</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box seat-occupied"></div>
                            <span>Occupied Seat</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box seat-mor"></div>
                            <span>Morning Seat</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box seat-eve"></div>
                            <span>Evening Seat</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box seat-vip"></div>
                            <span>VIP Seat</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<!--**********************************
            Content body end
        ***********************************-->




<?php $this->load->view('members/dash-footer') ?>