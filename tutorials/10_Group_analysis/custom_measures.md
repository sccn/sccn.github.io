---
layout: default
title: h. Custom measures
long_title: h. Custom measures
parent: 10. Group analysis
grand_parent: Tutorials 
has_toc: true
---

Using custom measures
=====================
{: .no_toc }
Let's assume you are using an EEGLAB plugin or custom code to compute some measure of interest, for example, alpha asymmetry, and you want to compare it between conditions or groups of subjects in a *STUDY*.

The [std_precomp.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=std_precomp.m) function accepts a custom function with the *customfunc* option. Before calling your function, std_precomp.m applies the usual dataset options, such as *interp*, *rmicacomps* or *rmclust*, and it then stores the result. Use the *customparams* option to pass additional parameters to your function. The custom measure is then read back with [std_readdata.m](http://sccn.ucsd.edu/eeglab/locatefile.php?file=std_readdata.m) using the *'datatype', 'custom'* option, so you may compute statistics on it like any other measure.

Custom measures are available from the command line only. Refer to the [group analysis scripting tutorial](/tutorials/11_Scripting/command_line_study_functions.html#computing-custom-measures) for a complete example.
