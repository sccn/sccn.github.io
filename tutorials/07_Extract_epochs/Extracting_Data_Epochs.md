---
layout: default
title: 7. Extract Data Epochs
long_title: 7. Extract Data Epochs
parent: Tutorials
nav_order: 7
---
Extracting data epochs
========================
{: .no_toc }

<details open markdown="block">
  <summary>
    Table of contents
  </summary>
  {: .text-delta }
- TOC
{:toc}
</details>

Load the sample EEGLAB dataset
---------

Select the <span style="color: brown">File</span> menu item and press the 
<span style="color: brown">Load existing dataset</span> sub-menu item. Select the tutorial file "eeglab_data.set" located in the "sample_data" folder of EEGLAB. Then press *Open*.

![Image:Pop_loadset.png](/assets/images/Pop_loadset.png)

Extracting data epochs
---------

To study the event-related EEG dynamics of continuously recorded data,
we must extract data epochs time-locked to events of interest (for
example, data epochs time-locked to onsets of one class of experimental
stimuli) by selecting <span style="color: brown">Tools → Extract epochs</span>
from the EEGLAB main user interface.

![Image:I51pop_epoch.png](/assets/images/epochs_pop_epoch_2026.png)


Click on the upper right button, marked *"…"*, of the resulting [pop_epoch.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_epoch.m) window, which calls up a browser box listing the
available event types.


![Image:I51pop_epoch_event.png](/assets/images/epochs_event_types_2026.png)


Here, choose event type *square* (onsets of square target stimuli in
this experiment), and press *Ok*. You may also type in the selected
event type directly in the upper text box of the [pop_epoch.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_epoch.m) window.


![Image:I51pop_epoch2.png](/assets/images/epochs_pop_epoch_square_2026.png)


Here, retain the default epoch limits (from 1 sec before to 2 sec
after the time-locking event). If you wish, add a descriptive name for
the new dataset. Then press *Ok*. A new window will pop up, offering
another chance to change the dataset name and/or save the dataset to a
disk file. Accept the defaults and enter *Ok*.

Extracting epochs does not remove the epoch baseline: since EEGLAB 2024.0,
the baseline removal window no longer pops up after the epochs are
extracted. Removing meaningless epoch baseline offsets is a separate,
optional operation, discussed in the next section.

In this example, the stimulus-locked windows are 3 seconds long. It is
often better to extract long data epochs, as here, to make
[time-frequency decomposition](/tutorials/08_Plot_data/Time-Frequency_decomposition.html) possible at lower (below 10 Hz)
frequencies.

Removing baseline values
---------

Removing a mean baseline value from each epoch is useful when baseline
differences between data epochs (e.g., those arising from low-frequency
drifts or artifacts) are present. These are not meaningfully
interpretable, but if left in the data, could skew the data analysis.
However, [high-pass filtering](/tutorials/05_Preprocess/Filtering.html) data is also a form of baseline correction,
rendering the current step optional. It is also essential to remember that
baseline correction introduces random offsets in each channel, something 
ICA and source reconstruction algorithms cannot easily cope with
(see the [ICA tutorial](/tutorials/06_RejectArtifacts/RunICA.html)).
Baseline correction should thus be used with caution and short baseline
windows (on the order of 100 milliseconds) avoided when possible.

After the data has been epoched, select
the <span style="color: brown">Tools → Remove epoch baseline</span> menu item
to call up the following window.


![Image:Pop_removebase.png](/assets/images/Pop_removebase.png)

Here we may specify the baseline period in each epoch (in ms) -- the
latency window in each epoch across which to compute the mean to
remove.

Note: There is no uniformly 'optimum' method
for selecting either the baseline period or the baseline value. Using
the mean value in the pre-stimulus period (the [pop_rmbase.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_rmbase.m) default) is effective for many datasets if the goal of the analysis
is to define transformations that occur in the data following the
time-locking events.

By default, baseline removal will be applied to all channels.
However, you can also choose specific channels by type (can be
specified while editing [channel
information](/tutorials/04_Import/Channel_Locations.html)), or manually
select them. Click on the '...' push buttons to see the list of
available types/channels for selection.

Press *Ok* to subtract the baseline (or *Cancel* to not remove the
baseline).

A new window will pop up to change the dataset name and/or save the dataset to a
disk file. With the default memory options, the baseline-removed data is
stored as a new dataset, and the original epoched dataset is kept (check
*Overwrite it in memory* to replace it instead). Accept the defaults and enter *Ok*.

Extracting sub-epochs
---------
Even after data epochs have been extracted, it is possible to extract sub-epochs with a reduced time range. This is done using the function [pop_select.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_select.m) called by selecting <span style="color: brown">Edit → Select data</span>. The example below would select data sub-epochs with the epoch time range from -500 ms to 1000 ms. 

![Image:pop_select_reepoch.png](/assets/images/epochs_select_time_2026.png)

Selecting data epochs
---------

It is usually not necessary to create a separate dataset for each subset of data epochs.
Conditions are compared by creating contrasts
at the [STUDY level](/tutorials/10_Group_analysis/working_with_study_designs.html) (the group analysis interface, which may also be used for single-subject analysis), which selects the relevant data epochs of each condition and ignores the others.

Nevertheless, there may be cases in which you might want to remove
specific artifactual or irrelevant data epochs. 

### Selecting a subset of data epochs

Select menu item <span style="color: brown">File</span> and press sub-menu item
<span style="color: brown">Load existing dataset</span>. Select the tutorial file "eeglab_data_epochs_ica.set" located in the "sample_data" folder of EEGLAB. Then press *Open*.

The simplest way to remove data epochs is by selecting epoch indices. 
This is done using the function [pop_select.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_select.m) called by selecting <span style="color: brown">Edit → Select data</span>. The example below selects epochs 1 to 10 (1:10 is MATLAB notation to indicate 1, 2, 3, 4, 5, 6, 7, 8, 9, 10).

![Image:pop_select_epochs.png](/assets/images/epochs_select_epochs_2026.png)

Alternatively, epochs 1 to 10 may be removed by checking the checkbox adjacent to the epoch edit box. 

### Selecting a subset of data epochs based on event information
In the EEGLAB sample dataset, half the targets appeared at position 1 and the other
half at position 2. In this section, we will keep all position 1 data epochs. Load the "eeglab_data_epochs_ica.set" tutorial dataset, as indicated in the previous section.

Select <span style="color: brown">Edit → Select epochs or events</span>. The [pop_selectevent.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_selectevent.m) window (below) will appear. Enter "1" in the textbox next to *position*, which will select all epochs in which the target appeared in position 1 (note the selected checkbox *Remove epochs not referenced by any selected event*). Press *Ok*.

![Image:pop_select_epoch.png](/assets/images/pop_select_epoch.png)

Note: The checkbox *Remove epochs not referenced by any selected event*,
above the *Cancel* button, is set by default. If this checkbox were unset
and the checkbox *Keep only selected events and remove all other
events* were set instead, the function would keep only the specified events
but would not remove the epochs that do not contain those events.

The confirmation window below appears. Press *Ok*.

![Image:confirm_epoch.png](/assets/images/confirm_epoch.png)

Now a [pop_newset.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=pop_newset.m) window for saving the new dataset pops up. We name this new dataset "Square, Position 1" and press *Ok*.

